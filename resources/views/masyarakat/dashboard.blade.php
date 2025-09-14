<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Masyarakat</title>
</head>
<body>
    <h2>Selamat Datang, {{ Auth::guard('masyarakat')->user()->nama_masyarakat }}</h2>
    <form method="GET" action="{{ route('masyarakat.dashboard') }}">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}">
        <select name="status">
            <option value="">Semua Status</option>
            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>0</option>
            <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit">Filter</button>
    </form>
    @if (session('success'))
        <div style="color: green; padding: 10px; border: 1px solid green;">
            {{ session('success') }}
            @if (session('new_pengaduan_id'))
                <br>ID Pengaduan Baru: {{ session('new_pengaduan_id') }}
            @endif
        </div>
    @endif
    <a href="{{ route('pengaduan.create') }}">Buat Pengaduan</a>
    <h3>Daftar Pengaduan</h3>
        @if (isset($pengaduan) && $pengaduan->isEmpty())
        <p>Tidak ada pengaduan yang diajukan.</p>
        @elseif (isset($pengaduan))
            <ul>
                @foreach ($pengaduan as $p)
                    <li>
                        {{ $p->isi_laporan }} 
                        (Tanggal: {{ $p->tgl_pengaduan }}) 
                        - Status: {{ $p->status }}
                        @if ($p->tanggapan)
                            <br><strong>Tanggapan Petugas:</strong> {{ $p->tanggapan->tanggapan }} 
                            (Tanggal: {{ $p->tanggapan->tgl_tanggapan }})
                        @else
                            <br><em>Belum ada tanggapan</em>
                        @endif
                        @if ($p->foto)
                            <img src="{{ asset('uploads/' . $p->foto) }}" alt="Foto Pengaduan" style="max-width: 200px;">
                        @else
                            <p>Tidak ada foto</p>
                        @endif
                        <form action="{{ route('pengaduan.destroy', $p->id_pengaduan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                        <br><a href="{{ route('pengaduan.showMasyarakat', $p->id_pengaduan) }}">Lihat Detail</a>
                        <br><a href="{{ route('pengaduan.edit', $p->id_pengaduan) }}">Edit</a>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Data pengaduan tidak tersedia.</p>
        @endif
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>