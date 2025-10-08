<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Layanan;
use App\Models\DataPemohon;
use App\Models\AkhirMasa;
use App\Models\Meninggal;
use App\Models\Mengundurkan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id(); // ambil user login
        $nama = auth()->id(); // ambil user login
        $pengajuan = DataPemohon::where('user_id', $userId)
        ->orderby('status', 'desc')
        ->get();
        $selesai = DataPemohon::where('user_id', $userId)
        ->where('status', 'selesai')
        ->count();
        $verifikasi = DataPemohon::where('user_id', $userId)
        ->where('status', 'verifikasi')
        ->count();
        $ditolak = DataPemohon::where('user_id', $userId)
        ->where('status', 'ditolak')
        ->count();
        $total = DataPemohon::where('user_id', $userId)
        ->count();
        return view('beranda', compact('pengajuan','selesai','verifikasi','ditolak','total','nama'));
    }
    public function ajuan_layanan(Request $request)
    {
          $request->validate([
            'layanan' => 'required',
        ]);

        // mapping radio button -> nama layanan
        $layananMap = [
            '2' => 'Penerbitan Keputusan Gubernur tentang Peresmian Pengangkatan dan Pemberhentian Pimpinan/Anggota DPRD Kab/Kota',
            // kalau ada pilihan lain tambahkan di sini
        ];

        $kode_pengajuan = strtoupper(Str::random(6));

        $layanan = Layanan::create([
            'kode_pengajuan' => $kode_pengajuan,
            'nama_layanan'   => $layananMap[$request->layanan] ?? 'Tidak Diketahui',
            'user_id'        => Auth::id(),
        ]);

        // redirect ke halaman next-step dengan kode pengajuan
        return redirect()->route('next-step', $layanan->kode_pengajuan);
    }
    public function nextStep($kode_pengajuan)
    {
        $layanan = Layanan::where('kode_pengajuan', $kode_pengajuan)->firstOrFail();

        return view('next-step', compact('layanan'));
    }

    public function submitData(Request $request, $kode_pengajuan)
    {
        // Validasi data umum
        $request->validate([
            'kabupaten' => 'required|string',
            'jenis'     => 'required|string',
            'objek'     => 'required|string',
            'penyebab'  => 'required|string',
        ]);

        // Generate kode unik pengajuan
        $kodePengajuan = $kode_pengajuan;

        // Simpan data pemohon
        $pemohon = DataPemohon::create([
            'kode_pengajuan' => $kodePengajuan,
            'kab' => $request->kabupaten,
            'jenis_usulan'          => $request->jenis,
            'objek'          => $request->objek,
            'penyebab'       => $request->penyebab,
            'user_id'        => Auth::id(),
            'status'        =>'Verifikasi',
        ]);

        // Simpan dokumen sesuai penyebab
        switch ($request->penyebab) {
            case 'berakhir':
                $this->simpanDokumenAkhirMasa($request, $kodePengajuan);
                break;

            case 'meninggal':
                $this->simpanDokumenMeninggal($request, $kodePengajuan);
                break;

            case 'mengundurkan':
                $this->simpanDokumenMengundurkan($request, $kodePengajuan);
                break;

            default:
                return response()->json([
                    'status' => 'error',
                    'message' => 'Penyebab tidak dikenali'
                ], 400);
        }

        return redirect()->route('selesai', $kodePengajuan)
    ->with('success', 'Pengajuan berhasil disimpan');

    }

    private function simpanDokumenAkhirMasa(Request $request, $kodePengajuan)
    {
        $data = new AkhirMasa();
        $data->kode_pengajuan = $kodePengajuan;

        if ($request->hasFile('dokumen1')) {
            $data->dokumen1 = $request->file('dokumen1')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen2')) {
            $data->dokumen2 = $request->file('dokumen2')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen3')) {
            $data->dokumen3 = $request->file('dokumen3')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen4')) {
            $data->dokumen4 = $request->file('dokumen4')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen5')) {
            $data->dokumen5 = $request->file('dokumen5')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen6')) {
            $data->dokumen6 = $request->file('dokumen6')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen7')) {
            $data->dokumen7 = $request->file('dokumen7')->store('dokumen/akhir_masa', 'public');
        }
        if ($request->hasFile('dokumen8')) {
            $data->dokumen8 = $request->file('dokumen8')->store('dokumen/akhir_masa', 'public');
        }
        // lanjutkan sesuai jumlah dokumen

        $data->save();
    }

    private function simpanDokumenMeninggal(Request $request, $kodePengajuan)
    {
        $data = new Meninggal();
        $data->kode_pengajuan = $kodePengajuan;

        if ($request->hasFile('dokumen1')) {
            $data->dokumen1 = $request->file('dokumen1')->store('dokumen/meninggal', 'public');
        }
        if ($request->hasFile('dokumen2')) {
            $data->dokumen2 = $request->file('dokumen2')->store('dokumen/meninggal', 'public');
        }

        $data->save();
    }

    private function simpanDokumenMengundurkan(Request $request, $kodePengajuan)
    {
        $data = new Mengundurkan();
        $data->kode_pengajuan = $kodePengajuan;

        if ($request->hasFile('dokumen1')) {
            $data->dokumen1 = $request->file('dokumen1')->store('dokumen/mengundurkan', 'public');
        }

        $data->save();
    }

public function selesai($kode_pengajuan)
{
    return view('selesai', compact('kode_pengajuan'));
}

public function tracking()
    {
        return view('tracking');
    }
public function track($id)
{
    $pengajuan = Pengajuan::findOrFail($id);
    $tracking =DB::table('tracking')->where('kode_pengajuan',$id)->get();
    return view('tracking', compact('pengajuan','tracking'));
}
    public function caritracking(Request $request)
    {
        $pengajuan = DataPemohon::with('user')
            ->where('kode_pengajuan', $request->kode_pengajuan)
            ->first();
        $tracking =DB::table('tracking')->where('kode_pengajuan',$request->kode_pengajuan)->get();
        return view('tracking', compact('pengajuan','tracking'));
    }
    public function pengajuan()
    {
        $pengajuan = DB::table('table_pengajuan')
        ->orderby('status', 'desc')
        ->get();
        return view('pengajuan', compact('pengajuan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $status = $request->status;
        $keterangan = $request->keterangan;
        DB::table('table_pengajuan')->where('id', $id)->update([
            'status' => $status,
            'verif' => $keterangan
        ]);

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function uploadSK(Request $request, $id)
    {
        $request->validate([
            'sk' => 'required|mimes:pdf,doc,docx|max:2048'
        ]);

        $file = $request->file('sk');
        $filename = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('sk');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0755, true);
    }
    $file->move($destinationPath, $filename);

        DB::table('table_pengajuan')->where('id', $id)->update([
            'sk' => $filename
        ]);

        return back()->with('success', 'SK berhasil diupload.');
    }
}
