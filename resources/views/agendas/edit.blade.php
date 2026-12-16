<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Agenda - AgendaKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">AgendaKu</a>
    </div>
</nav>

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-4">Edit Agenda</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('agendas.update', $agenda->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control"
                        value="{{ old('nama_kegiatan', $agenda->nama_kegiatan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                       @foreach (['Komik, Manga, Manhwa & Manhua', 'Game', 'Anime', 'Film', 'Musik', 'Lainnya'] as $kategori)
                            <option value="{{ $kategori }}"
                                {{ old('kategori', $agenda->kategori) == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label><br>

                    @if($agenda->gambar)
                        <img src="{{ asset('storage/'.$agenda->gambar) }}"
                            width="180" class="mb-2 rounded">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <label class="form-label d-block">Ganti Gambar (opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" class="form-control"
                        value="{{ old('tanggal_kegiatan', $agenda->tanggal_kegiatan->format('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control"
                        value="{{ old('lokasi', $agenda->lokasi) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penyelenggara</label>
                    <input type="text" name="penyelenggara" class="form-control"
                        value="{{ old('penyelenggara', $agenda->penyelenggara) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('agendas.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>