<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgendaKu - Agenda Hiburan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">AgendaKu</a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">Agenda Entertainment</span>

            <a href="{{ route('tentang') }}" class="btn btn-outline-info btn-sm">
                Tentang
            </a>

            <a href="{{ route('profil') }}" class="btn btn-outline-info btn-sm">
                Profil
            </a>

            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    Login Admin
                </a>
            @endguest

            @auth
                <a href="{{ route('agendas.manage') }}" class="btn btn-primary btn-sm">
                    Kelola Agenda
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold">Agenda Hiburan</h1>
            <p class="text-muted">
                Temukan jadwal event game, anime, film, manga, dan musik.
            </p>
        </div>

        @auth
            <a href="{{ route('agendas.create') }}" class="btn btn-primary">
                + Tambah Agenda
            </a>
        @endauth
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Pencarian agenda -->
    <div class="mb-4">
        <label for="searchAgenda" class="form-label fw-semibold">
            Cari Agenda
        </label>

        <input
            type="text"
            id="searchAgenda"
            class="form-control form-control-lg"
            placeholder="Cari nama kegiatan atau kategori..."
        >
    </div>

    <div class="row g-3" id="agendaList">

        @forelse($agendas as $agenda)
            <div class="col-md-4 agenda-item"
                 data-search="{{ strtolower($agenda->nama_kegiatan . ' ' . $agenda->kategori) }}">

                <div class="card h-100 shadow-sm">

                    @if($agenda->gambar)
                        <img src="{{ asset('storage/'.$agenda->gambar) }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">

                        <span class="badge bg-primary">
                            {{ $agenda->kategori }}
                        </span>

                        <h5 class="card-title mt-2">
                            <a href="{{ route('agendas.show', $agenda->id) }}"
                               class="text-decoration-none text-dark">
                                {{ $agenda->nama_kegiatan }}
                            </a>
                        </h5>

                        <p class="card-text text-muted">
                            {{ $agenda->deskripsi }}
                        </p>

                        <p class="mb-1">
                            <strong>Tanggal:</strong>
                            {{ $agenda->tanggal_kegiatan->format('d-m-Y') }}
                        </p>

                        <p class="mb-1">
                            <strong>Lokasi:</strong>
                            {{ $agenda->lokasi }}
                        </p>

                        <p>
                            <strong>Penyelenggara:</strong>
                            {{ $agenda->penyelenggara }}
                        </p>

                        @auth
                            <div class="d-flex gap-2 mt-3">

                                <a href="{{ route('agendas.edit', $agenda->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('agendas.destroy', $agenda->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        @endauth

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada agenda kegiatan.
                </div>
            </div>
        @endforelse

        <div class="col-12" id="noSearchResults" style="display:none;">
            <div class="alert alert-warning">
                Agenda yang kamu cari tidak ditemukan.
            </div>
        </div>

    </div>
</div>

<script>
    const searchInput = document.getElementById('searchAgenda');
    const agendaItems = document.querySelectorAll('.agenda-item');
    const noResults = document.getElementById('noSearchResults');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        agendaItems.forEach(function (item) {
            const data = item.dataset.search;

            if (data.includes(keyword)) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (agendaItems.length > 0 && visibleCount === 0) {
            noResults.style.display = '';
        } else {
            noResults.style.display = 'none';
        }
    });
</script>

</body>
</html>