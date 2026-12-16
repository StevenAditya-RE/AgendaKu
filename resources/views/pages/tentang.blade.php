<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - AgendaKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('agendas.index') }}">
            AgendaKu
        </a>

        <a href="{{ route('agendas.index') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Beranda
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Tentang AgendaKu</h1>
        <p class="text-muted">
            Temukan berbagai informasi acara hiburan dalam satu tempat.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-3">Apa itu AgendaKu?</h3>

            <p class="text-muted">
                AgendaKu merupakan website informasi agenda kegiatan
                yang berfokus pada dunia hiburan dan entertainment.
                Website ini dibuat untuk membantu pengunjung menemukan
                informasi mengenai berbagai acara menarik dengan lebih
                mudah dan praktis.
            </p>

            <p class="text-muted mb-0">
                Melalui AgendaKu, pengunjung dapat melihat jadwal kegiatan,
                tanggal pelaksanaan, lokasi acara, penyelenggara, serta
                informasi tambahan mengenai setiap kegiatan.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-3">Tujuan Website</h3>

            <p class="text-muted mb-0">
                AgendaKu bertujuan menjadi media informasi yang memudahkan
                masyarakat dalam mengetahui berbagai agenda hiburan.
                Website ini juga menyediakan fitur pencarian agar pengunjung
                dapat menemukan kegiatan berdasarkan nama maupun kategori.
            </p>
        </div>
    </div>

    <h3 class="fw-bold text-center mb-4">Kategori Hiburan</h3>

    <div class="row g-3 text-center">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2>🎮</h2>
                    <h5 class="fw-bold">Game</h5>
                    <p class="text-muted mb-0">
                        Informasi event dan kegiatan dunia game.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2>🎌</h2>
                    <h5 class="fw-bold">Anime & Manga</h5>
                    <p class="text-muted mb-0">
                        Agenda seputar anime, manga, dan budaya pop.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2>🎬</h2>
                    <h5 class="fw-bold">Film</h5>
                    <p class="text-muted mb-0">
                        Informasi acara dan kegiatan perfilman.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2>🎵</h2>
                    <h5 class="fw-bold">Musik</h5>
                    <p class="text-muted mb-0">
                        Konser, festival musik, dan acara lainnya.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2>🎭</h2>
                    <h5 class="fw-bold">Entertainment</h5>
                    <p class="text-muted mb-0">
                        Berbagai acara hiburan menarik lainnya.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <a href="{{ route('agendas.index') }}" class="btn btn-primary px-4">
            Lihat Agenda
        </a>
    </div>

</div>

<footer class="bg-dark text-white text-center py-3">
    <small>© {{ date('Y') }} AgendaKu - Agenda Hiburan</small>
</footer>

</body>
</html>