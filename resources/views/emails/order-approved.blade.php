<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesanan Disetujui</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f7fa; padding:30px;">

    <div style="max-width:600px; margin:auto; background:white; padding:30px; border-radius:12px;">

        <h2 style="color:#438fb9;">ALECYA</h2>

        <h3>Halo, {{ $order->customer_name }}!</h3>

        <p>
            Kami ingin menginformasikan bahwa pesanan desain Anda
            telah <strong>disetujui</strong>.
        </p>

        <p><strong>Detail Pesanan:</strong></p>

        <p>Jenis Desain: {{ $order->design_type }}</p>
        <p>Ukuran: {{ $order->size }}</p>
        <p>Paket: {{ $order->package ?? '-' }}</p>

        <p>
            Terima kasih telah mempercayakan kebutuhan desain Anda
            kepada ALECYA. Kami akan menghubungi Anda untuk proses
            selanjutnya.
        </p>

        <p>Salam,<br><strong>Tim ALECYA</strong></p>

    </div>

</body>
</html>
