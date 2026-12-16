<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Agenda - AgendaKu</title>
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

            <h2 class="fw-bold mb-4">Detail Agenda</h2>

            @if($agenda->gambar)
                <img src="{{ asset('storage/'.$agenda->gambar) }}"
                     class="img-fluid rounded mb-4"
                     style="max-height:350px; width:100%; object-fit:cover;">
            @endif

            <span class="badge bg-primary mb-2">
                {{ $agenda->kategori }}
            </span>

            <h1 class="fw-bold">{{ $agenda->nama_kegiatan }}</h1>

            <hr>

            <p><strong>Tanggal:</strong>
                {{ $agenda->tanggal_kegiatan->format('d-m-Y') }}
            </p>

            <p><strong>Lokasi:</strong> {{ $agenda->lokasi }}</p>

            <p><strong>Penyelenggara:</strong> {{ $agenda->penyelenggara }}</p>

            <h5 class="mt-4">Deskripsi</h5>
            <p>{{ $agenda->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

            <a href="{{ route('agendas.index') }}" class="btn btn-secondary mt-3">
                Kembali
            </a>

            <a href="{{ route('agendas.edit', $agenda->id) }}" class="btn btn-warning mt-3">
                Edit Agenda
            </a>

        </div>
    </div>
</div>

</body>
</html>