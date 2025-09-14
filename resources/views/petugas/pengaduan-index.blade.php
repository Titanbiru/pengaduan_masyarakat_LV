<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pengaduan</title>
</head>
<body>
    <h2>Daftar Pengaduan</h2>
    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    @if (isset($pengaduan) && $pengaduan->isEmpty())
        <p>Tidak ada pengaduan.</p>
    @elseif (isset($pengaduan))
        <ul>
            @foreach ($pengaduan as $p)
                <li>
                    {{ $p->isi_laporan }} 
                    (Pelapor: {{ $p->masyarakat->nama }})
                    - Status: {{ $p->status }}
                    - <a href="{{ route('pengaduan.show', $p->id_pengaduan) }}">Lihat Detail</a>
                    @if ($p->status === '0')
                        <form action="{{ route('pengaduan.verify', $p->id_pengaduan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Verifikasi</button>
                        </form>
                    @endif
                </li>
                <br>
            @endforeach
        </ul>
    @else
        <p>Data pengaduan tidak tersedia.</p>
    @endif
    <a href="{{ Auth::guard('petugas')->user()->level === 'admin' ? route('admin.dashboard') : route('petugas.dashboard') }}">Kembali ke Dashboard</a>
</body>
</html>