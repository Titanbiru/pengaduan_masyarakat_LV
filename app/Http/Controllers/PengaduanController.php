<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class PengaduanController extends Controller
{
    // Method untuk menampilkan daftar pengaduan
    public function create()
    {
        return view('masyarakat.create-pengaduan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi_laporan' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $pengaduan = new Pengaduan();
        $pengaduan->id_pengaduan = 'PG' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        $pengaduan->nik = Auth::guard('masyarakat')->user()->nik;
        $pengaduan->isi_laporan = $request->isi_laporan;
        $pengaduan->status = '0';
        $pengaduan->tgl_pengaduan = now()->toDateString();
        $pengaduan->save();
        
        
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $pengaduan->foto = $filename;
            $pengaduan->save();
        }

        return redirect()->route('masyarakat.dashboard')->with('success', 'Pengaduan berhasil dikirim.')->with('new_pengaduan_id', $pengaduan->id_pengaduan);

    }

    public function index()
    {
        $query = Pengaduan::with('masyarakat');

        // Debug parameter yang diterima
        $tanggal = request()->has('tanggal') && !empty(request('tanggal')) ? request('tanggal') : null;
        $status = request()->has('status') && !empty(request('status')) ? request('status') : null;

        // Filter berdasarkan tanggal
        if ($tanggal) {
            $query->whereDate('tgl_pengaduan', $tanggal);
        }

        // Filter berdasarkan status
        if ($status) {
            $query->where('status', $status);
        }

        $pengaduan = $query->get();
        return view('petugas.pengaduan-index', compact('pengaduan'));
    }

    public function show($id_pengaduan)
    {
        $pengaduan = Pengaduan::with('masyarakat')->findOrFail($id_pengaduan);
        $tanggapan = Tanggapan::where('id_pengaduan', $id_pengaduan)->first();
        return view('petugas.tanggapan-form', compact('pengaduan', 'tanggapan'));
    }

    public function storeTanggapan(Request $request, $id_pengaduan)
    {
        $request->validate([
            'tanggapan' => 'required|string',
        ]);

        $pengaduan = Pengaduan::findOrFail($id_pengaduan);
        $pengaduan->status = 'selesai';
        $pengaduan->save();

        $tanggapan = new Tanggapan();
        $tanggapan->id_tanggapan = 'TG' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        $tanggapan->id_pengaduan = $id_pengaduan;
        $tanggapan->nik = Auth::guard('petugas')->user()->nik; // Ambil nik dari petugas
        $tanggapan->tanggapan = $request->tanggapan;
        $tanggapan->tgl_tanggapan = now()->toDateString();
        $tanggapan->save();

        // Update status pengaduan menjadi 'proses'

        return redirect()->route('pengaduan.index')->with('success', 'Tanggapan berhasil dikirim.');
    }

    public function verify($id_pengaduan)
    {
        $pengaduan = Pengaduan::findOrFail($id_pengaduan);
        $pengaduan->status = 'verified'; // Ubah menjadi 'verified' atau sesuai kebutuhan
        $pengaduan->save();
        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil diverifikasi.');
    }

    public function validatePengaduan($id_pengaduan)
    {
        $pengaduan = Pengaduan::findOrFail($id_pengaduan);
        $pengaduan->status = 'completed'; // Ubah menjadi 'completed' atau sesuai
        $pengaduan->save();
        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil divalidasi.');
    }

    public function dashboardMasyarakat(Request $request)
    {
        $query = Pengaduan::where('nik', Auth::guard('masyarakat')->user()->nik)->with('tanggapan');

        if ($request->has('tanggal')&& $request->tanggal) {
            $query->whereDate('tgl_pengaduan', $request->tanggal);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $pengaduan = $query->get();
        return view('masyarakat.dashboard', compact('pengaduan'));
    }

    public function edit($id_pengaduan)
    {
        $pengaduan = Pengaduan::where('nik', Auth::guard('masyarakat')->user()->nik)->where('id_pengaduan', $id_pengaduan)->firstOrFail();
        return view('masyarakat.edit-pengaduan', compact('pengaduan'));
    }

    public function update(Request $request, $id_pengaduan)
    {
        $request->validate([
            'isi_laporan' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        $pengaduan = Pengaduan::where('nik', Auth::guard('masyarakat')->user()->nik)
            ->where('id_pengaduan', $id_pengaduan)
            ->firstOrFail();

        $pengaduan->isi_laporan = $request->isi_laporan;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($pengaduan->foto && file_exists(public_path('uploads/' . $pengaduan->foto))) {
                unlink(public_path('uploads/' . $pengaduan->foto));
            }
            $fotoName = Str::random(20) . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads'), $fotoName);
            $pengaduan->foto = $fotoName; 
        }

        $pengaduan->save();

        return redirect()->route('masyarakat.dashboard')->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function showMasyarakat($id_pengaduan)
    {
        $pengaduan = Pengaduan::with(['masyarakat', 'tanggapan'])->findOrFail($id_pengaduan);
        return view('masyarakat.pengaduan-detail', compact('pengaduan'));
    }

    public function dashboardAdmin()
    {
        $stats = [
            'total_pengaduan' => Pengaduan::count(),
            'pengaduan_proses' => Pengaduan::where('status', 'proses')->count(),
            'pengaduan_selesai' => Pengaduan::where('status', 'selesai')->count(),
            'total_masyarakat' => \App\Models\Masyarakat::count(),
            'total_petugas' => \App\Models\Petugas::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function dashboardPetugas()
    {
        return view('petugas.dashboard');
    }
        public function generateLaporan()
    {
        $pengaduan = Pengaduan::with('masyarakat', 'tanggapan.petugas')->get();
        $pdf = \PDF::loadView('admin.laporan-pengaduan', compact('pengaduan'));
        return $pdf->download('laporan-pengaduan.pdf');
    }

        public function destroy($id_pengaduan)
    {
        $pengaduan = Pengaduan::where('nik', Auth::guard('masyarakat')->user()->nik)
            ->where('id_pengaduan', $id_pengaduan)
            ->firstOrFail();

        if ($pengaduan->foto && file_exists(public_path('uploads/' . $pengaduan->foto))) {
            unlink(public_path('uploads/' . $pengaduan->foto));
        }

        $pengaduan->delete();

        return redirect()->route('masyarakat.dashboard')->with('success', 'Pengaduan berhasil dihapus.');
    }
}
