<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Agenda - AgendaKu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: left;
            font-size: 11px;
        }

        th {
            background-color: #eeeeee;
        }

        .gambar {
            width: 75px;
            height: 65px;
            object-fit: contain;
        }

        .print-button {
            padding: 10px 18px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            .print-button {
                display: none;
            }

            body {
                margin: 10px;
            }
        }
    </style>
</head>

<body>

    <button class="print-button" onclick="window.print()">
        Cetak / Simpan PDF
    </button>

    <h2>LAPORAN AGENDA KEGIATAN</h2>
    <p>AgendaKu - Entertainment Events</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Kegiatan</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Penyelenggara</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($agendas as $agenda)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if ($agenda->gambar)
                            <img
                                src="{{ asset('storage/' . $agenda->gambar) }}"
                                class="gambar"
                                alt="Poster agenda"
                            >
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $agenda->nama_kegiatan }}</td>
                    <td>{{ $agenda->kategori }}</td>
                    <td>{{ $agenda->tanggal_kegiatan->format('d-m-Y') }}</td>
                    <td>{{ $agenda->lokasi }}</td>
                    <td>{{ $agenda->penyelenggara }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada agenda.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>