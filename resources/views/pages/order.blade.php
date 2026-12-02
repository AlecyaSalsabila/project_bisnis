@extends('layouts.app')

@section('content')

<section class="order-heading">

    <p class="eyebrow">MULAI PROYEK BERSAMA KAMI</p>

    <h1>
        Mari Wujudkan
        <span>Ide Kreatif Anda.</span>
    </h1>

    <p>
        Ceritakan kebutuhan desain Anda kepada kami.
        Isi formulir berikut agar kami dapat memahami
        konsep dan hasil desain yang Anda inginkan.
    </p>

</section>


<section class="order-section">

    <div class="order-intro">

        <p class="eyebrow">FORMULIR PEMESANAN</p>

        <h2>Ceritakan Kebutuhan Desain Anda</h2>

        <p>
            Lengkapi informasi berikut dengan benar
            agar proses pengerjaan berjalan lancar.
        </p>

        <div class="order-steps">
            <div>
                <span>01</span>
                <p>Isi Data</p>
            </div>

            <div>
                <span>02</span>
                <p>Jelaskan Konsep</p>
            </div>

            <div>
                <span>03</span>
                <p>Kirim Pesanan</p>
            </div>
        </div>

    </div>


    <form
        action="{{ route('order.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="custom-order-form"
    >

        @csrf

       
@if(session('success'))

    <div class="success">
        <h3>Pesanan Berhasil Dikirim!</h3>

        <p>{{ session('success') }}</p>

        <div class="order-confirmation-detail">
            <p>
                Nomor Pesanan:
                <strong>#{{ session('orderNumber') }}</strong>
            </p>

            <p>
                Tanggal Pemesanan:
                <strong>{{ session('orderDate') }}</strong>
            </p>
        </div>
    </div>

@endif

        @if($errors->any())
            <div class="error">
                <strong>Mohon periksa kembali formulir:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <div class="form-heading">
            <span>01</span>
            <div>
                <h3>Informasi Pelanggan</h3>
                <p>Masukkan informasi diri Anda.</p>
            </div>
        </div>


        <div class="form-grid">

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input
                    type="text"
                    name="customer_name"
                    value="{{ old('customer_name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label>Alamat Email *</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                >
            </div>

            <div class="form-group full-width">
                <label>Nomor WhatsApp *</label>
                <input
                    type="tel"
                    name="whatsapp"
                    value="{{ old('whatsapp') }}"
                    placeholder="Contoh: 081234567890"
                    required
                >
            </div>

        </div>


        <div class="form-line"></div>


        <div class="form-heading">
            <span>02</span>
            <div>
                <h3>Detail Desain</h3>
                <p>Tentukan jenis dan ukuran desain.</p>
            </div>
        </div>


        <div class="form-grid">

            <div class="form-group">
                <label>Jenis Desain *</label>

                <select name="design_type" required>
                    <option value="">Pilih jenis desain</option>

                    @foreach([
                        'Desain Logo',
                        'Desain Poster',
                        'Desain Media Sosial',
                        'Banner',
                        'Flyer',
                        'Desain Lainnya'
                    ] as $type)

                        <option
                            value="{{ $type }}"
                            {{ old('design_type') == $type ? 'selected' : '' }}
                        >
                            {{ $type }}
                        </option>

                    @endforeach

                </select>
            </div>


            <div class="form-group">
                <label>Ukuran Desain *</label>

                <select name="size" required>
                    <option value="">Pilih ukuran desain</option>

                    @foreach([
                        'A4',
                        'A3',
                        '1080 x 1080 px',
                        '1080 x 1920 px',
                        '1920 x 1080 px',
                        'Ukuran Khusus'
                    ] as $size)

                        <option
                            value="{{ $size }}"
                            {{ old('size') == $size ? 'selected' : '' }}
                        >
                            {{ $size }}
                        </option>

                    @endforeach

                </select>
            </div>


            

<div class="form-group full-width">
    <label>Paket Desain</label>

    <select name="package" id="package-select">

        <option value="">Pesanan Khusus</option>

        @foreach($packages as $package)

            <option
                value="{{ $package->name }}"
                data-price="{{ $package->price }}"
                {{ old('package', $selectedPackage?->name ?? '') == $package->name ? 'selected' : '' }}
            >
                {{ $package->name }}
            </option>

        @endforeach

    </select>

    <small>
        Pilih paket langsung di sini atau melalui halaman
        Layanan dan Harga.
    </small>
</div>

<div class="order-price-summary" id="package-price-box" style="display: none;">

    <div>
        <span>Paket yang Dipilih</span>
        <strong id="selected-package-name"></strong>
    </div>

    <div>
        <span>Total Harga</span>
        <h2 id="selected-package-price"></h2>
    </div>

</div>

<div class="form-line"></div>

        <div class="form-heading">
            <span>03</span>
            <div>
                <h3>Konsep dan Referensi</h3>
                <p>Jelaskan desain yang Anda inginkan.</p>
            </div>
        </div>


        <div class="form-group">
            <label>Deskripsi atau Brief Desain *</label>

            <textarea
                name="brief"
                rows="6"
                placeholder="Ceritakan konsep, warna, tema, tulisan, atau detail lain yang Anda inginkan..."
                required
            >{{ old('brief') }}</textarea>
        </div>


        <div class="form-group upload-group">

            <label>Unggah Gambar Referensi</label>

            <div class="upload-area">

                <input
                    type="file"
                    name="reference_file"
                    id="reference_file"
                    accept=".jpg,.jpeg,.png,.pdf"
                >

                <label for="reference_file" class="upload-label">
                    <span class="upload-icon">↑</span>

                    <strong>Pilih File Referensi</strong>

                    <span>
                        Unggah gambar JPG, PNG, atau PDF.
                        Maksimal 5 MB.
                    </span>
                </label>

            </div>

        </div>
<div class="form-line"></div>

<div class="form-heading">
    <span>04</span>
    <div>
        <h3>Informasi Pembayaran</h3>
        <p>Pembayaran melalui QRIS ALECYA.</p>
    </div>
</div>

<div class="qris-payment">

    <h3>Pembayaran QRIS</h3>

    <p>
        Silakan pindai kode QRIS berikut untuk melakukan pembayaran.
    </p>

    <img
        src="{{ asset('images/qris-alecya.png') }}"
        alt="QRIS Pembayaran ALECYA"
    >

    @if($selectedPackage)
        <div class="qris-total">
            <span>Total Pembayaran</span>

            <strong>
                Rp{{ number_format($selectedPackage->price, 0, ',', '.') }}
            </strong>
        </div>
    @else
        <p class="qris-note">
            Total pembayaran menyesuaikan kebutuhan
            dan kesepakatan pesanan khusus.
        </p>
    @endif

</div>

        <div class="form-submit">

            <p>
                Pastikan seluruh informasi sudah benar
                sebelum mengirim pesanan.
            </p>

            <button type="submit" class="button">
                Kirim Pesanan ↗
            </button>

        </div>

    </form>

</section>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const packageSelect = document.getElementById('package-select');
    const priceBox = document.getElementById('package-price-box');
    const packageName = document.getElementById('selected-package-name');
    const packagePrice = document.getElementById('selected-package-price');

    function updatePackagePrice() {

        const selectedOption = packageSelect.options[packageSelect.selectedIndex];

        const price = selectedOption.dataset.price;
        const name = selectedOption.value;

        if (!name || !price) {
            priceBox.style.display = 'none';
            return;
        }

        packageName.textContent = name;

        packagePrice.textContent = 'Rp' + 
            Number(price).toLocaleString('id-ID');

        priceBox.style.display = 'flex';
    }

    packageSelect.addEventListener('change', updatePackagePrice);

    updatePackagePrice();

});
</script>

@endsection