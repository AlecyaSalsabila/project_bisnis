@extends('layouts.admin')

@section('title', 'Dashboard Admin - ALECYA')
@section('page-heading', 'Dashboard Admin')

@section('content')

<style>
.admin-wrapper {
    display: flex;
    min-height: 85vh;
    background: #f4f7fa;
    color: #20211e;
}

.admin-sidebar {
    width: 230px;
    background: #20211e;
    color: white;
    padding: 30px 20px;
    flex-shrink: 0;
}

.admin-sidebar h2 {
    font-size: 25px;
    margin-bottom: 5px;
}

.admin-sidebar small {
    color: #6ab5e0;
    letter-spacing: 2px;
}

.admin-sidebar p {
    margin-top: 45px;
    color: #9ca3a8;
    font-size: 12px;
}

.admin-sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin-top: 10px;
    border-radius: 7px;
}

.admin-sidebar a.active,
.admin-sidebar a:hover {
    background: #6ab5e0;
    color: #20211e;
}

.admin-main {
    flex: 1;
    padding: 35px;
    min-width: 0;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 15px;
}

.admin-header h1 {
    font-size: 28px;
}

.admin-header span {
    color: #68717a;
}

.admin-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 35px;
}

.admin-stat {
    background: white;
    padding: 23px;
    border-radius: 12px;
    border: 1px solid #e5ebef;
}

.admin-stat p {
    color: #68717a;
    font-size: 13px;
}

.admin-stat h2 {
    font-size: 30px;
    margin-top: 10px;
}

.admin-table-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e5ebef;
    overflow-x: auto;
}

.admin-table-box h2 {
    margin-bottom: 20px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.admin-table th,
.admin-table td {
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid #edf0f2;
    font-size: 13px;
}

.admin-table th {
    color: #68717a;
    background: #f8fafb;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.status-menunggu {
    background: #fff1cf;
    color: #a66a00;
}

.status-disetujui {
    background: #d9f5e5;
    color: #167544;
}

.status-ditolak {
    background: #ffe0e0;
    color: #bd3434;
}

.admin-action {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.admin-action a,
.admin-action button {
    border: none;
    padding: 8px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 11px;
    cursor: pointer;
}

.btn-detail {
    background: #e5f3fc;
    color: #2876a5;
}

.btn-approve {
    background: #d9f5e5;
    color: #167544;
}

.btn-reject {
    background: #ffe0e0;
    color: #bd3434;
}

.admin-alert {
    padding: 14px;
    background: #d9f5e5;
    color: #167544;
    border-radius: 7px;
    margin-bottom: 20px;
}

.admin-empty {
    text-align: center !important;
    padding: 35px !important;
    color: #68717a;
}

@media(max-width: 900px) {
    .admin-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .admin-wrapper {
        flex-direction: column;
    }

    .admin-sidebar {
        width: auto;
    }

    .admin-main {
        padding: 20px 12px;
    }

    .admin-header {
        align-items: flex-start;
        flex-direction: column;
    }
    .btn-whatsapp {
    background: #dcf5e6;
    color: #167544;
    border: none;
    padding: 8px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 11px;
    cursor: pointer;
}
</style>

<div class="admin-wrapper">

    <aside class="admin-sidebar">
        <h2>ALECYA</h2>
        <small>ADMIN PANEL</small>

        <p>MENU UTAMA</p>

        <a href="{{ route('admin.dashboard') }}" class="active">
            Dashboard
        </a>
    </aside>

    <main class="admin-main">

        <div class="admin-header">
            <div>
                <h1>Dashboard Admin</h1>
                <span>Selamat datang di panel admin ALECYA.</span>
            </div>
            <strong>Administrator</strong>
        </div>

        @if(session('success'))
            <div class="admin-alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="admin-stats">

            <div class="admin-stat">
                <p>Total Pesanan</p>
                <h2>{{ $totalOrders }}</h2>
            </div>

            <div class="admin-stat">
                <p>Menunggu</p>
                <h2>{{ $pendingOrders }}</h2>
            </div>

            <div class="admin-stat">
                <p>Disetujui</p>
                <h2>{{ $approvedOrders }}</h2>
            </div>

            <div class="admin-stat">
                <p>Ditolak</p>
                <h2>{{ $rejectedOrders }}</h2>
            </div>

        </div>

        <div class="admin-table-box">

            <h2>Daftar Pesanan Customer</h2>

            <table class="admin-table">
                <thead>
    <tr>
        <th>No.</th>
        <th>Nama Customer</th>
        <th>Jenis Desain</th>
        <th>Paket</th>
        <th>Harga</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
</thead>

                <tbody>
                    @forelse($orders as $index => $order)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->design_type }}</td>
                           <td>{{ $order->package ?? 'Pesanan Khusus' }}</td>

<td>
    @php
        $price = $packagePrices->get($order->package)?->price;
    @endphp

    {{ $price !== null ? 'Rp' . number_format($price, 0, ',', '.') : 'Menyesuaikan' }}
</td>

<td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="status
                                    @if($order->status == 'Menunggu') status-menunggu
                                    @elseif($order->status == 'Disetujui') status-disetujui
                                    @else status-ditolak
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </td>

                           
                            <td>
                                <div class="admin-action">

                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('admin.detail', $order->id) }}"
                                       class="btn-detail">
                                        Detail
                                    </a>

                                    {{-- Tombol Setujui dan Tolak --}}
                                    @if($order->status == 'Menunggu')

                                        <form action="{{ route('admin.status', $order->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="Disetujui">

                                            <button type="submit" class="btn-approve">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.status', $order->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="Ditolak">

                                            <button type="submit" class="btn-reject">
                                                Tolak
                                            </button>
                                        </form>

                                    @endif
                                    @if($order->status == 'Disetujui')

   @php
    $phone = preg_replace('/\D+/', '', $order->whatsapp);

    if (str_starts_with($phone, '0')) {
        $phone = '62' . substr($phone, 1);
    }

    $nomorPesanan = $index + 1;

    $message = "Halo {$order->customer_name}, pesanan desain Anda di ALECYA dengan nomor #{$nomorPesanan} telah disetujui. Silakan hubungi kami untuk informasi pembayaran dan proses selanjutnya. Terima kasih.";
@endphp
    @if($phone)
        <a
            href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-whatsapp"
        >
            WhatsApp
        </a>
    @endif

@endif

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.destroy', $order->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pesanan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty">
    Belum ada pesanan customer.
</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

    </main>

</div>

@endsection