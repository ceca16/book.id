<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title>Tambah Buku | Buku.id</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
	<style>
		.form-container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; }
		.form-group { margin-bottom: 20px; }
		.form-group label { display:block; margin-bottom:8px; font-weight:500; }
		.form-group input, .form-group textarea, .form-group select { width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; }
		.form-actions { display:flex; gap:10px; margin-top:30px; }
		.btn { padding:10px 20px; border:none; border-radius:4px; cursor:pointer; }
		.btn-save { background:#4CAF50; color:#fff; flex:1; }
		.btn-cancel { background:#999; color:#fff; flex:1; text-align:center; display:flex; align-items:center; justify-content:center; }
	</style>
</head>
<body>

@include('admin.partials.nav')

<section class="hero">
	<div class="hero-text">
		<h1>Tambah Buku</h1>
		<p>Tambahkan buku baru ke koleksi</p>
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

	<form action="{{ route('admin.book.store') }}" method="POST" enctype="multipart/form-data">
		@csrf

		<div class="form-group">
			<label for="title">Judul Buku</label>
			<input type="text" id="title" name="title" value="{{ old('title') }}" required>
		</div>

		<div class="form-group">
			<label for="author">Penulis</label>
			<input type="text" id="author" name="author" value="{{ old('author') }}" required>
		</div>

		<div class="form-group">
			<label for="publisher">Penerbit</label>
			<input type="text" id="publisher" name="publisher" value="{{ old('publisher') }}" required>
		</div>

		<div class="form-group">
			<label for="isbn">ISBN</label>
			<input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" placeholder="Contoh: 9786020324789">
		</div>

		<div class="form-group">
			<label for="category_id">Kategori</label>
			<select id="category_id" name="category_id">
				<option value="">-- Pilih Kategori --</option>
				@foreach($categories as $category)
					<option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
				@endforeach
			</select>
		</div>

		<div class="form-group">
			<label for="publication_year">Tahun Terbit</label>
			<input type="number" id="publication_year" name="publication_year" value="{{ old('publication_year') }}" min="1900" max="{{ date('Y') }}" required>
		</div>

		<div class="form-group">
			<label for="pages">Halaman</label>
			<input type="number" id="pages" name="pages" value="{{ old('pages') }}" min="1" placeholder="Contoh: 320">
		</div>

		<div class="form-group">
			<label for="total_copies">Stok</label>
			<input type="number" id="total_copies" name="total_copies" value="{{ old('total_copies', 0) }}" min="0" required>
		</div>

		<div class="form-group">
            <label for="cover_image">Upload Cover Image</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/*">
            <small style="color:#666; display:block; margin-top:6px;">Atau masukkan URL gambar di bawah jika berasal dari Google atau sumber eksternal.</small>
        </div>

        <div class="form-group">
            <label for="cover_image_url">Cover Image URL (opsional)</label>
            <input type="url" id="cover_image_url" name="cover_image_url" value="{{ old('cover_image_url') }}" placeholder="https://example.com/cover.jpg atau data:image/...">
            <small style="color:#666; display:block; margin-top:6px;">Masukkan URL lengkap gambar (http/https) atau base64 data URL (data:image/...). Form akan memilih upload file terlebih dahulu jika diisi.</small>        </div>

        <div class="form-group" id="preview-container" style="display:none;">
            <label>Preview:</label>
            <img id="cover-preview" src="" alt="Preview cover" style="max-height:150px; display:block; margin-top:8px; border:1px solid #ccc; border-radius:4px;" />
        </div>
		<div class="form-actions">
			<button type="submit" class="btn btn-save">Simpan</button>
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
