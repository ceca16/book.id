<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\BookController;


Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');

Route::get('/signup', [SignupController::class, 'index'])->name('signup');
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        // ambil 5 buku populer berdasarkan rating tertinggi
        $books = \App\Models\Book::orderBy('rating', 'desc')->take(5)->get();
        return view('user.dashboard', compact('books'));
    })->name('dashboard');

    Route::get('/koleksi', function () {
        $books = \App\Models\Book::with('category')->get();
        return view('user.koleksi', compact('books'));
    })->name('koleksi');

    Route::get('/kategori/{slug}', function ($slug) {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
        $books = \App\Models\Book::where('category_id', $category->id)->with('category')->get();
        return view('user.kategori', compact('books', 'category'));
    })->name('kategori.show');

    // new user pages
    Route::get('/profile', function () {
        $user = auth()->user();
        $borrowings = \App\Models\Borrowing::with('book')
            ->where('user_id', $user->id)
            ->orderBy('borrowed_date', 'desc')
            ->get();
        $viewedBookIds = collect(session('viewed_book_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();
        $viewedBooks = collect();

        if ($viewedBookIds->isNotEmpty()) {
            $idOrder = $viewedBookIds->all();
            $viewedBooks = \App\Models\Book::whereIn('id', $idOrder)
                ->get()
                ->sortBy(fn ($book) => array_search($book->id, $idOrder, true))
                ->values();
        }

        return view('user.profileuser', compact('user', 'borrowings', 'viewedBooks'));
    })->name('profile');

    Route::get('/profile/edit', function () {
        $user = auth()->user();
        return view('user.profileedit', compact('user'));
    })->name('profile.edit');

    Route::post('/profile', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // only attempt to save profile_photo if column exists
        if ($request->hasFile('profile_photo') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'profile_photo')) {
            $file = $request->file('profile_photo');
            $path = $file->store('profile_photos', 'public');
            // remove old photo if exists
            if ($user->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_photo);
            }
            $validated['profile_photo'] = $path;
        }

        // remove profile_photo key if column missing to avoid errors
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'profile_photo')) {
            unset($validated['profile_photo']);
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
            unset($validated['phone']);
        }

        $user->update($validated);
        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui');
    })->name('profile.update');

    Route::get('/riwayat', function () {
        $borrowings = \App\Models\Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->orderBy('borrowed_date', 'desc')
            ->get();
        return view('user.riwayatuser', compact('borrowings'));
    })->name('riwayat');

    Route::get('/peminjaman/{book}', function (\App\Models\Book $book) {
        $viewedBookIds = collect(session('viewed_book_ids', []))
            ->reject(fn ($id) => (int) $id === (int) $book->id)
            ->prepend($book->id)
            ->take(20)
            ->values()
            ->all();
        session(['viewed_book_ids' => $viewedBookIds]);

        $activeBorrowing = \App\Models\Borrowing::query()
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->latest('id')
            ->first();

        $reviews = \App\Models\Review::with('user')
            ->where('book_id', $book->id)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('user.halaman_peminjaman', compact('book', 'reviews', 'activeBorrowing'));
    })->name('peminjaman.show');

    Route::post('/peminjaman', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'duration' => 'required|integer|in:7,14,30',
            'terms' => 'required'
        ]);

        $activeBorrowing = \App\Models\Borrowing::query()
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->latest('id')
            ->first();

        if ($activeBorrowing) {
            return redirect()
                ->route('peminjaman.detail', $activeBorrowing->id)
                ->with('error', 'Anda masih memiliki peminjaman aktif. Kembalikan buku terlebih dahulu sebelum meminjam buku lain.');
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $book = \App\Models\Book::query()
                ->whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $duration = (int) $validated['duration'];
            $now = now();

            $notesPayload = array_filter([
                'requested_duration_days' => $duration,
                'terms_agreed_at' => $now->toDateTimeString(),
            ]);

            $queuePosition = (int) \App\Models\Reservation::query()
                ->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'ready'])
                ->max('queue_position');
            $queuePosition = max(1, $queuePosition + 1);

            $reservation = \App\Models\Reservation::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'reserved_date' => $now,
                'reservation_expires' => $now->copy()->addDays($duration),
                'status' => $book->available_copies > 0 ? 'ready' : 'pending',
                'queue_position' => $book->available_copies > 0 ? 1 : $queuePosition,
                'notes' => json_encode($notesPayload, JSON_UNESCAPED_UNICODE),
            ]);

            $borrowing = \App\Models\Borrowing::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'borrowed_date' => $now,
                'due_date' => $now->copy()->addDays($duration),
                'status' => 'pending',
                'notes' => json_encode(array_merge($notesPayload, [
                    'reservation_id' => $reservation->id,
                ]), JSON_UNESCAPED_UNICODE),
            ]);

            return redirect()
                ->route('peminjaman.detail', $borrowing->id)
                ->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu konfirmasi admin.');
        });
    })->name('peminjaman.store');

    Route::get('/peminjaman/detail/{borrowing}', function (\App\Models\Borrowing $borrowing) {
        abort_if($borrowing->user_id !== auth()->id(), 403);

        $borrowing->load(['book.category', 'user']);

        $effectiveStatus = $borrowing->status;
        if ($effectiveStatus === 'borrowed' && $borrowing->due_date < now()) {
            $effectiveStatus = 'overdue';
        }

        $today = now();
        $borrowedDate = $borrowing->borrowed_date->copy()->startOfDay();
        $dueDate = $borrowing->due_date->copy()->startOfDay();

        $totalDays = max(1, $borrowedDate->diffInDays($dueDate));

        $rawElapsed = max(0, $borrowedDate->diffInDays($today->copy()->startOfDay(), false));
        if ($rawElapsed < 0) {
            $rawElapsed = 0;
        }
        $elapsedDays = min(
            $totalDays,
            $rawElapsed + (in_array($effectiveStatus, ['borrowed', 'overdue'], true) ? 1 : 0)
        );

        $remainingDays = max(0, $today->copy()->startOfDay()->diffInDays($dueDate, false));
        $daysLate = $today->greaterThan($dueDate->copy()->endOfDay())
            ? $dueDate->diffInDays($today->copy()->startOfDay())
            : 0;
        $finePerDay = 5000;
        $fineAmount = $daysLate * $finePerDay;

        $loanCode = 'LOAN-' . $borrowing->borrowed_date->format('Ymd') . '-' . str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT);

        $notesMeta = [];
        if (!empty($borrowing->notes)) {
            $decoded = json_decode($borrowing->notes, true);
            if (is_array($decoded)) {
                $notesMeta = $decoded;
            }
        }

        return view('user.detail_peminjaman', compact(
            'borrowing',
            'effectiveStatus',
            'totalDays',
            'elapsedDays',
            'remainingDays',
            'daysLate',
            'fineAmount',
            'finePerDay',
            'loanCode',
            'notesMeta'
        ));
    })->name('peminjaman.detail');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Petugas routes
Route::middleware(['auth', 'petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/databuku', [BookController::class, 'index'])->name('admin.databuku');
    Route::get('/admin/book/create', [BookController::class, 'create'])->name('admin.book.create');
    Route::post('/admin/book', [BookController::class, 'store'])->name('admin.book.store');
    Route::get('/admin/book/{book}/edit', [BookController::class, 'edit'])->name('admin.book.edit');
    Route::put('/admin/book/{book}', [BookController::class, 'update'])->name('admin.book.update');
    Route::delete('/admin/book/{book}', [BookController::class, 'destroy'])->name('admin.book.destroy');

    Route::get('/admin/datauser', [UserController::class, 'index'])->middleware('admin_only')->name('admin.datauser');
    Route::get('/admin/petugas/create', [UserController::class, 'createPetugas'])->middleware('admin_only')->name('admin.petugas.create');
    Route::post('/admin/petugas', [UserController::class, 'storePetugas'])->middleware('admin_only')->name('admin.petugas.store');
    Route::get('/admin/user/{user}/edit', [UserController::class, 'edit'])->middleware('admin_only')->name('admin.user.edit');
    Route::put('/admin/user/{user}', [UserController::class, 'update'])->middleware('admin_only')->name('admin.user.update');
    Route::delete('/admin/user/{user}', [UserController::class, 'destroy'])->middleware('admin_only')->name('admin.user.destroy');

    Route::get('/admin/peminjaman', [PeminjamanController::class, 'index'])->name('admin.peminjaman');
    Route::put('/admin/peminjaman/{id}/confirm', [PeminjamanController::class, 'confirm'])->name('admin.peminjaman.confirm');

    // Category management
    Route::get('/admin/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/admin/categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{category}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/admin/pengembalian', [App\Http\Controllers\Admin\PengembalianController::class, 'index'])->name('admin.pengembalian');
    Route::put('/admin/pengembalian/{id}', [App\Http\Controllers\Admin\PengembalianController::class, 'update'])->name('admin.pengembalian.update');
});
