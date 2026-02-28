<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori | Buku.id</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <style>.form-container{max-width:600px;margin:40px auto;padding:24px;background:#fff;border-radius:8px}</style>
</head>
<body>
@include('admin.partials.nav')
<div class="form-container">
    <h1>Edit Kategori</h1>
    @if ($errors->any())<div style="background:#f8d7da;padding:12px;margin-bottom:12px;border-radius:4px">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom:12px">
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px">
        </div>
        <div style="margin-bottom:12px">
            <label>Slug (opsional)</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px">
        </div>
        <div style="margin-bottom:12px">
            <label>Deskripsi (opsional)</label>
            <textarea name="description" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px">{{ old('description', $category->description) }}</textarea>
        </div>
        <div style="display:flex;gap:8px">
            <button class="btn" style="background:#4caf50;color:#fff;padding:8px 12px;border-radius:4px;border:none">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="btn" style="background:#999;color:#fff;padding:8px 12px;border-radius:4px;text-decoration:none">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
