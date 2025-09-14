<h1>Laporan Pengaduan</h1>
<table>
    <tr>
        <th>ID</th>
        <th>NIK</th>
        <th>Isi Laporan</th>
        <th>Status</th>
    </tr>
    @foreach ($pengaduan as $p)
        <tr>
            <td>{{ $p->id_pengaduan }}</td>
            <td>{{ $p->nik }}</td>
            <td>{{ $p->isi_laporan }}</td>
            <td>{{ $p->status }}</td>
        </tr>
    @endforeach
</table>