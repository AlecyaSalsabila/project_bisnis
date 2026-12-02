<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Mail\OrderApprovedMail;
use Illuminate\Support\Facades\Mail;
use App\Models\ServicePackage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
   public function index()
{
    $orders = Order::latest()->get();

    $packagePrices = ServicePackage::whereIn(
        'name',
        $orders->pluck('package')->filter()->unique()
    )->get()->keyBy('name');

    $totalOrders = Order::count();

    $pendingOrders = Order::where('status', 'Menunggu')->count();

    $approvedOrders = Order::where('status', 'Disetujui')->count();

    $rejectedOrders = Order::where('status', 'Ditolak')->count();

    return view('admin.dashboard', compact(
        'orders',
        'packagePrices',
        'totalOrders',
        'pendingOrders',
        'approvedOrders',
        'rejectedOrders'
    ));
}
    public function show($id)
    {
        $order = Order::findOrFail($id);

        return view('admin.detail', compact('order'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
        ]);

        $order = Order::findOrFail($id);

        $order->status = $request->status;

        $order->save();

        return redirect()
            ->back()
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }


public function sendEmail($id)
{
    $order = Order::findOrFail($id);

    if ($order->status !== 'Disetujui') {
        return back()->with('error', 'Pesanan harus disetujui terlebih dahulu.');
    }

    if (!filter_var($order->email, FILTER_VALIDATE_EMAIL)) {
        return back()->with('error', 'Alamat email customer tidak valid.');
    }

    try {
        Mail::to($order->email)->send(
            new OrderApprovedMail($order)
        );

        return back()->with(
            'success',
            'Email berhasil dikirim ke ' . $order->email
        );

    } catch (\Throwable $e) {
        \Log::error('Gagal mengirim email ALECYA: ' . $e->getMessage());

        return back()->with(
            'error',
            'Email gagal dikirim. Periksa konfigurasi SMTP pada file .env.'
        );
    }
}


    public function destroy($id)
{
    $order = Order::findOrFail($id);

    // Hapus file referensi
    if ($order->reference_file) {
        Storage::disk('public')->delete($order->reference_file);
    }

    // Hapus pesanan
    $order->delete();

    // Reset nomor otomatis jika semua pesanan sudah dihapus
    if (Order::count() === 0) {
        DB::statement('ALTER TABLE orders AUTO_INCREMENT = 1');
    }

    return redirect()
        ->route('admin.dashboard')
        ->with('success', 'Pesanan berhasil dihapus.');
}
}
