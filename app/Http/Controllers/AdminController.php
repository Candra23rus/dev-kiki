<?php

namespace App\Http\Controllers;

use App\Models\DataPemohon;
use App\Models\Tracking;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   public function index()
    {
        $pemohon = DataPemohon::with(['akhir_masas','meninggal','mengundurkan'])->get();
        return view('admin.dashboard', compact('pemohon'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pemohon = DataPemohon::findOrFail($id);
        $pemohon->status = $request->status;
        $pemohon->save();

        Tracking::create([
        'kode_pengajuan' => $pemohon->kode_pengajuan,
        'status'         => $request->status,
        'ket'            => 'APPROVED', // karena ini Accept
        'tanggal'        => now()->toDateString(),
        'user_id'        => Auth::id(), // user admin yang update
    ]);

        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }
    public function accept($id)
{
    $pemohon = DataPemohon::findOrFail($id);
    $pemohon->status = 'Diterima';
    $pemohon->save();

    return redirect()->back()->with('success', 'Pengajuan diterima.');
}

public function reject(Request $request, $id)
{
    $pemohon = DataPemohon::findOrFail($id);
    $pemohon->status = $request->status;
    $pemohon->save();

     Tracking::create([
        'kode_pengajuan' => $pemohon->kode_pengajuan,
        'status'         => $request->status,
        'ket'            => 'REJECT', // karena ini Accept
        'alasan'        =>$request->alasan,
        'tanggal'        => now()->toDateString(),
        'user_id'        => Auth::id(), // user admin yang update
    ]);

    return redirect()->back()->with('error', 'Pengajuan ditolak.');
}
}
