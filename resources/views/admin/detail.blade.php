@extends('layouts.admin')

@section('title', 'Detail Pesanan - ALECYA')
@section('page-heading', 'Detail Pesanan Customer')

@section('content')
@if(session('success'))
    <div style="padding:12px; background:#d9f5e5; color:#167544; border-radius:6px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="padding:12px; background:#ffe0e0; color:#bd3434; border-radius:6px; margin-bottom:15px;">
        {{ session('error') }}
    </div>
@endif
<div style="max-width:850px; margin:50px auto; padding:25px; background:white; border-radius:12px;">

    <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>

    <h1 style="margin:25px 0;">Detail Pesanan Customer</h1>

    <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
    <p><strong>Email:</strong> {{ $order->email }}</p>
    <p><strong>WhatsApp:</strong> {{ $order->whatsapp }}</p>
    <p><strong>Jenis Desain:</strong> {{ $order->design_type }}</p>
    <p><strong>Ukuran:</strong> {{ $order->size }}</p>
    <p><strong>Paket:</strong> {{ $order->package ?? '-' }}</p>
    <p><strong>Brief:</strong> {{ $order->brief }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>

    @if($order->reference_file)
        <p>
            <strong>File Referensi:</strong>
            <a href="{{ asset('storage/' . $order->reference_file) }}"
               target="_blank">
                Lihat File
            </a>
        </p>
    @endif

    @if($order->status == 'Menunggu')

        <form action="{{ route('admin.status', $order->id) }}"
              method="POST"
              style="display:inline-block; margin-top:20px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="Disetujui">

            <button type="submit"
                    style="padding:12px 20px; background:#16834c; color:white; border:0; border-radius:6px;">
                Setujui Pesanan
            </button>
        </form>

        <form action="{{ route('admin.status', $order->id) }}"
              method="POST"
              style="display:inline-block; margin-top:20px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="Ditolak">

            <button type="submit"
                    style="padding:12px 20px; background:#c93d3d; color:white; border:0; border-radius:6px;">
                Tolak Pesanan
            </button>
        </form>

    @endif

   
@if($order->status == 'Disetujui')

    @php
        $phone = preg_replace('/\D+/', '', $order->whatsapp ?? '');

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        $message = 'Halo ' . $order->customer_name .
            ', pesanan desain Anda di ALECYA telah kami setujui. ' .
            'Terima kasih telah mempercayakan kebutuhan desain Anda kepada kami. ' .
            'Kami akan menghubungi Anda untuk proses selanjutnya.';
    @endphp

    @if($phone)
        <a href="https://wa.me/{{ $phone }}?text={{ rawurlencode($message) }}"
           target="_blank"
           rel="noopener noreferrer"
           style="display:inline-block; margin-top:20px; padding:12px 20px; background:#25D366; color:white; text-decoration:none; border-radius:6px;">
            Kirim WhatsApp
        </a>
    @else
        <p>Nomor WhatsApp customer belum tersedia.</p>
    @endif

@endif


<form action="{{ route('admin.sendEmail', $order->id) }}"
      method="POST"
      style="display:inline-block; margin-top:20px;">

    @csrf

    <button type="submit"
            onclick="return confirm('Kirim email persetujuan kepada customer?')"
            style="padding:12px 20px; background:#438fb9; color:white; border:0; border-radius:6px; cursor:pointer;">

        Kirim Email

    </button>
</form>

</div>

@endsection
