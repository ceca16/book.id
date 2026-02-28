<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
</head>
<body>

@include('admin.partials.nav')

<section class="hero">
    <div class="hero-text">
        <h1>Selamat Datang Kembali</h1>
        <p>Yuk lanjutkan membaca buku favoritmu di Buku.id</p>

        <a href="{{ route('admin.databuku') }}" class="btn-hijau">
            Lihat Koleksi
        </a>
    </div>
</section>

<section class="info">
    <div class="info-card">
        <span>📚</span>
        <div>
            <h4>Buku Tersedia</h4>
            <p>{{ $availableCopies }} Buku</p>
        </div>
    </div>

    <div class="info-card">
        <span>👥</span>
        <div>
            <h4>Total User</h4>
            <p>{{ $totalUsers }} User</p>
        </div>
    </div>

    <div class="info-card">
        <span>📝</span>
        <div>
            <h4>Riwayat Peminjaman</h4>
            <p>{{ $totalBorrowings }} Peminjaman</p>
        </div>
    </div>
</section>

<section class="books">
    <h2>Daftar Buku</h2>

    @if(isset($allBooks) && count($allBooks) > 0)
        <div class="book-list">
            @foreach($allBooks as $book)
                @php
                    $coverUrl = 'https://via.placeholder.com/200x260?text=No+Cover';
                    if(!empty($book->cover_image)) {
                        if(preg_match('/^(https?:\/\/|data:image)/', $book->cover_image)) {
                            $coverUrl = $book->cover_image;
                        } elseif(\Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image)) {
                            $coverUrl = asset('storage/' . $book->cover_image);
                        }
                    }
                    $activeBorrowers = $book->borrowings->map(function ($borrowing) {
                        return [
                            'name' => $borrowing->user->name ?? '-',
                            'due_date' => optional($borrowing->due_date)->format('d M Y'),
                            'status' => $borrowing->status,
                        ];
                    })->values()->all();
                    $activeBorrowersEncoded = base64_encode(json_encode($activeBorrowers, JSON_UNESCAPED_UNICODE));
                @endphp
                <div class="book-card">
                    <img src="{{ $coverUrl }}" alt="{{ $book->title }}">
                    <h4 title="{{ $book->title }}">{{ $book->title }}</h4>
                    <p class="book-publisher" title="{{ $book->publisher }}">Penerbit: {{ $book->publisher ?? '-' }}</p>
                    <button
                        type="button"
                        class="detail-btn open-book-detail"
                        data-title="{{ $book->title ?? '-' }}"
                        data-cover="{{ $coverUrl }}"
                        data-author="{{ $book->author ?? '-' }}"
                        data-publisher="{{ $book->publisher ?? '-' }}"
                        data-year="{{ $book->publication_year ?? '-' }}"
                        data-isbn="{{ $book->isbn ?? '-' }}"
                        data-language="{{ $book->language ?? '-' }}"
                        data-pages="{{ $book->pages ?? '-' }}"
                        data-format="{{ $book->format ?? '-' }}"
                        data-rating="{{ $book->rating ?? '-' }}"
                        data-stock="{{ ($book->available_copies ?? 0) . '/' . ($book->total_copies ?? 0) }}"
                        data-description="{{ $book->description ?? '-' }}"
                        data-borrowers="{{ $activeBorrowersEncoded }}"
                        data-borrowers-count="{{ count($activeBorrowers) }}"
                    >
                        Detail Buku
                    </button>
                </div>
            @endforeach
        </div>
    @else
        <p>Belum ada buku di perpustakaan.</p>
    @endif
</section>

<div id="bookDetailModal" class="book-modal" aria-hidden="true">
    <div class="book-modal-content" role="dialog" aria-modal="true" aria-labelledby="modalBookTitle">
        <button type="button" class="book-modal-close" id="closeBookModal">&times;</button>
        <div class="book-modal-body">
            <img id="modalBookCover" src="https://via.placeholder.com/200x260?text=No+Cover" alt="Cover Buku">
            <div class="book-modal-info">
                <h3 id="modalBookTitle">-</h3>
                <p><strong>Penulis:</strong> <span id="modalBookAuthor">-</span></p>
                <p><strong>Penerbit:</strong> <span id="modalBookPublisher">-</span></p>
                <p><strong>Tahun:</strong> <span id="modalBookYear">-</span></p>
                <p><strong>ISBN:</strong> <span id="modalBookIsbn">-</span></p>
                <p><strong>Bahasa:</strong> <span id="modalBookLanguage">-</span></p>
                <p><strong>Halaman:</strong> <span id="modalBookPages">-</span></p>
                <p><strong>Format:</strong> <span id="modalBookFormat">-</span></p>
                <p><strong>Rating:</strong> <span id="modalBookRating">-</span></p>
                <p><strong>Stok:</strong> <span id="modalBookStock">-</span></p>
                <p><strong>Deskripsi:</strong></p>
                <p id="modalBookDescription" class="book-modal-description">-</p>
                <div class="borrowers-btn-row">
                    <button type="button" class="detail-btn modal-borrowers-btn" id="toggleBorrowersBtn">Lihat Peminjam Aktif</button>
                </div>
            </div>
            <div id="borrowersPanel" class="borrowers-panel" hidden>
                <p id="borrowersSummary" class="borrowers-summary">-</p>
                <ul id="borrowersList" class="borrowers-list"></ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('bookDetailModal');
        const closeBtn = document.getElementById('closeBookModal');
        const openButtons = document.querySelectorAll('.open-book-detail');

        const modalBookCover = document.getElementById('modalBookCover');
        const modalBookTitle = document.getElementById('modalBookTitle');
        const modalBookAuthor = document.getElementById('modalBookAuthor');
        const modalBookPublisher = document.getElementById('modalBookPublisher');
        const modalBookYear = document.getElementById('modalBookYear');
        const modalBookIsbn = document.getElementById('modalBookIsbn');
        const modalBookLanguage = document.getElementById('modalBookLanguage');
        const modalBookPages = document.getElementById('modalBookPages');
        const modalBookFormat = document.getElementById('modalBookFormat');
        const modalBookRating = document.getElementById('modalBookRating');
        const modalBookStock = document.getElementById('modalBookStock');
        const modalBookDescription = document.getElementById('modalBookDescription');
        const toggleBorrowersBtn = document.getElementById('toggleBorrowersBtn');
        const borrowersPanel = document.getElementById('borrowersPanel');
        const borrowersSummary = document.getElementById('borrowersSummary');
        const borrowersList = document.getElementById('borrowersList');

        const fallback = '-';

        function valueOrFallback(value) {
            return value && value.trim() !== '' ? value : fallback;
        }

        function renderBorrowers(borrowers) {
            borrowersList.innerHTML = '';

            if (!borrowers.length) {
                borrowersSummary.textContent = 'Belum ada user yang sedang meminjam buku ini.';
                return;
            }

            borrowersSummary.textContent = 'Total peminjam aktif: ' + borrowers.length + ' user';
            borrowers.forEach(function (borrower) {
                const item = document.createElement('li');
                const dueDate = valueOrFallback(borrower.due_date);
                const status = valueOrFallback(borrower.status);
                item.textContent = borrower.name + ' - Jatuh tempo: ' + dueDate + ' (' + status + ')';
                borrowersList.appendChild(item);
            });
        }

        function openModal(button) {
            modalBookCover.src = button.dataset.cover || 'https://via.placeholder.com/200x260?text=No+Cover';
            modalBookTitle.textContent = valueOrFallback(button.dataset.title);
            modalBookAuthor.textContent = valueOrFallback(button.dataset.author);
            modalBookPublisher.textContent = valueOrFallback(button.dataset.publisher);
            modalBookYear.textContent = valueOrFallback(button.dataset.year);
            modalBookIsbn.textContent = valueOrFallback(button.dataset.isbn);
            modalBookLanguage.textContent = valueOrFallback(button.dataset.language);
            modalBookPages.textContent = valueOrFallback(button.dataset.pages);
            modalBookFormat.textContent = valueOrFallback(button.dataset.format);
            modalBookRating.textContent = valueOrFallback(button.dataset.rating);
            modalBookStock.textContent = valueOrFallback(button.dataset.stock);
            modalBookDescription.textContent = valueOrFallback(button.dataset.description);

            let borrowers = [];
            try {
                borrowers = JSON.parse(atob(button.dataset.borrowers || ''));
            } catch (e) {
                borrowers = [];
            }
            renderBorrowers(Array.isArray(borrowers) ? borrowers : []);
            borrowersPanel.hidden = true;

            const count = parseInt(button.dataset.borrowersCount || '0', 10);
            toggleBorrowersBtn.textContent = count > 0
                ? 'Lihat Peminjam Aktif (' + count + ')'
                : 'Lihat Peminjam Aktif (0)';

            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        openButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                openModal(button);
            });
        });

        closeBtn.addEventListener('click', closeModal);

        toggleBorrowersBtn.addEventListener('click', function () {
            borrowersPanel.hidden = !borrowersPanel.hidden;
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
    });
</script>

</body>
</html>
