<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ServicePackage;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
{
    $packages = ServicePackage::all();

    $packageName = request()->query('package');

    $selectedPackage = $packageName
        ? ServicePackage::where('name', $packageName)->first()
        : null;

    return view('pages.order', compact(
        'packages',
        'selectedPackage'
    ));
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:20',
            'design_type' => 'required|string|max:100',
            'size' => 'required|string|max:100',
            'package' => 'nullable|string|max:100',
            'brief' => 'required|string',
            'reference_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('reference_file')) {
            $data['reference_file'] = $request
                ->file('reference_file')
                ->store('references', 'public');
        }

        $order = Order::create($data);

        return redirect()
            ->route('order.create')
            ->with('success', 'Pesanan berhasil dikirim! Terima kasih telah mempercayakan kebutuhan desain Anda kepada ALECYA.')
            ->with('orderDate', $order->created_at->format('d-m-Y H:i'))
            ->with('orderNumber', $order->id);
    }
}