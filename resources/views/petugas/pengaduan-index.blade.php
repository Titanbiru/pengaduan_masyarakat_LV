<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pengaduan</title>
</head>
<body>
    <h2>Daftar Pengaduan <small>(Verifikasi: 0 → Proses, Validasi: Proses → Valid, Hapus: Semua Status)</small></h2>
    <form method="GET" action="{{ route('pengaduan.index') }}">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}">
        <select name="status">
            <option value="">Semua Status</option>
            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Baru (0)</option>
            <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit">Filter</button>
        <a href="{{ route('pengaduan.index') }}" style="margin-left: 10px;">Reset Filter</a>
    </form>
    <table border="1">
        <tr>
            <th>ID Pengaduan</th>
            <th>Tanggal Pengaduan</th>
            <th>Nama Masyarakat</th>
            <th>Isi Laporan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @foreach ($pengaduan as $p)
            <tr>
                <td>{{ $p->id_pengaduan }}</td>
                <td>{{$p->tgl_pengaduan}}</td>
                <td>{{ $p->masyarakat->nama }}</td>
                <td>{{ $p->isi_laporan }}</td>
                <td>{{ $p->status }}</td>
                <td>
                    - <a href="{{ route('pengaduan.show', $p->id_pengaduan) }}">Lihat Detail</a>
                    <br><br>
                    @if ($p->status === '0')
                        <form action="{{ route('pengaduan.verify', $p->id_pengaduan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Verifikasi</button>
                        </form>
                    @elseif ($p->status === 'proses')
                        <form action="{{ route('pengaduan.validate', $p->id_pengaduan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Validasi</button>
                        </form>
                    @endif
                    <br>
                    <form action="{{ route('pengaduan.destroy', $p->id_pengaduan) }}" method="POST" onsubmit="return confirm('Yakin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <a href="{{ Auth::guard('petugas')->user()->level === 'admin' ? route('admin.dashboard') : route('petugas.dashboard') }}">Kembali ke Dashboard</a>
</body>
</html>