<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Closure;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::paginate(10);
        return view('admin.databuku', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.create-book', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'publication_year' => 'required|numeric|min:1900|max:' . date('Y'),
            'pages' => 'nullable|integer|min:1',
            'total_copies' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|max:2048',
            'cover_image_url' => ['nullable', $this->validateImageUrl()],
        ]);

        $data = $request->only([
            'title','isbn','description','author','publisher','publication_year','category_id','total_copies','language','pages','format','rating'
        ]);

        // set available_copies equal to total_copies by default
        $data['available_copies'] = $request->input('total_copies', 0);

        // handle uploaded file first
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        } elseif ($request->filled('cover_image_url')) {
            $data['cover_image'] = $request->input('cover_image_url');
        }

        Book::create($data);

        return redirect()->route('admin.databuku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.edit-book', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'publication_year' => 'required|numeric|min:1900|max:' . date('Y'),
            'pages' => 'nullable|integer|min:1',
            'total_copies' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|max:2048',
            'cover_image_url' => ['nullable', $this->validateImageUrl()],
        ]);

        $data = $request->only([
            'title','isbn','description','author','publisher','publication_year','category_id','total_copies','language','pages','format','rating'
        ]);

        // handle cover image upload or URL
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        } elseif ($request->filled('cover_image_url')) {
            $data['cover_image'] = $request->input('cover_image_url');
        }

        $book->update($data);

        return redirect()->route('admin.databuku')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.databuku')->with('success', 'Buku berhasil dihapus');
    }

    /**
     * Validate image URL (http/https or base64 data URL)
     */
    private function validateImageUrl(): Closure
    {
        return function ($attribute, $value, $fail) {
            if (!preg_match('/^(https?:\/\/|data:image\/)/', $value)) {
                $fail('The ' . $attribute . ' must be a valid URL or base64 data URL.');
            }
        };
    }
}
