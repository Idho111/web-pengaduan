<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Menampilkan Dashboard Admin
    public function index()
    {
        // Ambil semua laporan, urutkan dari yang terbaru
        $complaints = Complaint::latest()->get();
        return view('admin.dashboard', compact('complaints'));
    }

    // Mengubah Status Laporan
    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        // Update status sesuai pilihan
        $complaint->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    // Menghapus Laporan (Opsional)
    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();
        return back()->with('success', 'Laporan dihapus.');
    }
}
