<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku | Buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <style>
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn-save {
            background-color: #4CAF50;
            color: white;
            flex: 1;
        }

        .btn-save:hover {
            background-color: #45a049;
        }

        .btn-cancel {
            background-color: #999;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
        }

        .btn-cancel:hover {
            background-color: #888;
        }

        .error-message {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .error-list {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }

        .error-list li {
            margin: 5px 0;
        }
    </style>
</head>
<body>

@include('admin.partials.nav')

<section class="hero">
    <div class="hero-text">
        <h1>Edit Buku</h1>
        <p>Perbarui data buku perpustakaan</p>
    </div>
</section>

<div class="form-container">
    @if ($errors->any())
        <div class="error-message">
            <strong>Terjadi kesalahan validasi!</strong>
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.book.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Judul Buku</label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                value="{{ old('title', $book->title) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="author">Penulis</label>
            <input 
                type="text" 
                id="author" 
                name="author" 
                value="{{ old('author', $book->author) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="publisher">Penerbit</label>
            <input 
                type="text" 
                id="publisher" 
                name="publisher" 
                value="{{ old('publisher', $book->publisher) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="isbn">ISBN</label>
            <input 
                type="text" 
                id="isbn" 
                name="isbn" 
                value="{{ old('isbn', $book->isbn) }}"
                placeholder="Contoh: 9786020324789"
            >
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="publication_year">Tahun Terbit</label>
            <input 
                type="number" 
                id="publication_year" 
                name="publication_year" 
                value="{{ old('publication_year', $book->publication_year) }}"
                min="1900"
                max="{{ date('Y') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="pages">Halaman</label>
            <input 
                type="number" 
                id="pages" 
                name="pages" 
                value="{{ old('pages', $book->pages) }}"
                min="1"
                placeholder="Contoh: 320"
            >
        </div>

        <div class="form-group">
            <label for="total_copies">Stok</label>
            <input 
                type="number" 
                id="total_copies" 
                name="total_copies" 
                value="{{ old('total_copies', $book->total_copies) }}"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label for="cover_image">Upload Cover Image (opsional)</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/*">
            @if($book->cover_image)
                <div style="margin-top:8px">
                    <img src="{{ preg_match('/^(https?:\/\/|data:image)/', $book->cover_image) ? $book->cover_image : asset('storage/' . $book->cover_image) }}" alt="cover" style="height:80px; object-fit:cover; border-radius:6px;" />
                </div>
            @endif
            <small style="color:#666; display:block; margin-top:6px;">Jika diupload, akan mengganti cover saat ini.</small>
        </div>

        <div class="form-group">
            <label for="cover_image_url">Cover Image URL (opsional)</label>
            <input type="url" id="cover_image_url" name="cover_image_url" value="{{ old('cover_image_url', $book->cover_image) }}" placeholder="https://example.com/cover.jpg atau data:image/...">
            <small style="color:#666; display:block; margin-top:6px;">Masukkan URL lengkap gambar (http/https) atau base64 data URL (data:image/...). Jika diisi dan tidak ada file yang diupload, field ini akan disimpan sebagai cover.</small>
        </div>

        <div class="form-group" id="preview-container" style="display:none;">
            <label>Preview:</label>
            <img id="cover-preview" src="" alt="Preview cover" style="max-height:150px; display:block; margin-top:8px; border:1px solid #ccc; border-radius:4px;" />
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-save">Simpan Perubahan</button>
            <a href="{{ route('admin.databuku') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function(){
        const fileInput = document.getElementById('cover_image');
        const urlInput = document.getElementById('cover_image_url');
        const preview = document.getElementById('cover-preview');
        const previewContainer = document.getElementById('preview-container');

        function showPreview(src){
            preview.src = src;
            previewContainer.style.display = 'block';
        }

        // initialize with existing cover if present
        @if($book->cover_image)
            showPreview(`{{ preg_match('/^(https?:\/\/|data:image)/', $book->cover_image) ? $book->cover_image : asset('storage/' . $book->cover_image) }}`);
        @endif

        fileInput.addEventListener('change', function(){
            if(this.files && this.files[0]){
                const reader = new FileReader();
                reader.onload = function(e){
                    showPreview(e.target.result);
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        urlInput.addEventListener('input', function(){
            const url = this.value.trim();
            if(url){
                showPreview(url);
            }
        });
    });
</script>

</body>
</html>
