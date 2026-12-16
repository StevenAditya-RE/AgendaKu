<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pembuat - AgendaKu</title>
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
        <h1 class="fw-bold">Profil Pembuat</h1>
        <p class="text-muted">
            Informasi mengenai pengembang website AgendaKu.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5 text-center">

                    <div class="mb-4">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                             style="width:120px; height:120px; font-size:45px;">
                            👤
                        </div>
                    </div>

                    <h3 class="fw-bold">Steven Aditya Pernando</h3>

                    <p class="text-muted">
                        Mahasiswa
                    </p>

                    <hr>

                    <div class="text-start mt-4">

                        <p>
                            <strong>Nama:</strong>
                            Steven Aditya Pernando
                        </p>

                        <p>
                            <strong>NIM:</strong>
                            251011701044
                        </p>

                        <p>
                            <strong>Program Studi:</strong>
                            Sistem Informasi
                        </p>

                        <p>
                            <strong>Universitas:</strong>
                            Universitas Pamulang
                        </p>

                        <p>
                            <strong>Proyek:</strong>
                            AgendaKu - Agenda Hiburan
                        </p>

                    </div>

                    <hr>

                    <h5 class="fw-bold mt-4">Tentang Pembuat</h5>

                    <p class="text-muted">
                        Website AgendaKu merupakan proyek pengembangan
                        aplikasi berbasis web menggunakan framework Laravel.
                        Website ini dibuat sebagai sarana penyampaian
                        informasi agenda kegiatan hiburan.
                    </p>

                    <a href="{{ route('agendas.index') }}" class="btn btn-primary mt-3">
                        Kembali ke Agenda
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>

<footer class="bg-dark text-white text-center py-3">
    <small>© {{ date('Y') }} AgendaKu - Agenda Hiburan</small>
</footer>

</body>
</html>