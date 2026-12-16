<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Agenda - AgendaKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('agendas.index') }}" class="navbar-brand fw-bold">
            AgendaKu
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('agendas.index') }}" class="btn btn-outline-light btn-sm">
                Lihat Website
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm" type="submit">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Kelola Agenda</h2>
            <p class="text-muted mb-0">Halaman pengelolaan agenda kegiatan.</p>
        </div>

        <a href="{{ route('agendas.create') }}" class="btn btn-primary">
    + Tambah Agenda
</a>

<a href="{{ route('agendas.print') }}" target="_blank" class="btn btn-danger">
    Export PDF
</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table id="agendaTable" class="table table-striped table-bordered align-middle w-100">

                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama Kegiatan</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Penyelenggara</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($agendas as $agenda)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($agenda->gambar)
                                        <img src="{{ asset('storage/'.$agenda->gambar) }}"
                                             width="70"
                                             height="50"
                                             style="object-fit:cover;">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $agenda->nama_kegiatan }}</td>
                                <td>{{ $agenda->kategori }}</td>
                                <td>{{ $agenda->tanggal_kegiatan->format('d-m-Y') }}</td>
                                <td>{{ $agenda->lokasi }}</td>
                                <td>{{ $agenda->penyelenggara }}</td>

                                <td>
                                    <div class="d-flex gap-2">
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
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            @if($agendas->isEmpty())
                <p class="text-center text-muted mt-3">
                    Belum ada agenda kegiatan.
                </p>
            @endif

        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script>
    new DataTable('#agendaTable', {
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ agenda",
            infoEmpty: "Belum ada agenda",
            zeroRecords: "Agenda tidak ditemukan",
            emptyTable: "Belum ada agenda kegiatan",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Berikutnya",
                previous: "Sebelumnya"
            }
        }
    });
</script>

</body>
</html>