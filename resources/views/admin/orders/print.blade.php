<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice &amp; Label Kirim — {{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 24px; }
        .box { border: 1px solid #d1d5db; padding: 16px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 14px; }
        .right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()" style="padding:8px 16px;margin-bottom:16px;cursor:pointer;">Cetak Sekarang</button>

    <div class="box">
        <h2>INVOICE — DORANMARKETPLACE</h2>
        <p><strong>No. Pesanan:</strong> {{ $order->order_number }} | <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
        <p><strong>Status:</strong> {{ $order->statusLabel() }} | <strong>Pembayaran:</strong> {{ strtoupper($order->payment?->method ?? '-') }} ({{ $order->payment?->status ?? '-' }})</p>
        <table>
            <thead>
                <tr><th>Produk</th><th>Varian</th><th>Qty</th><th class="right">Harga</th><th class="right">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->variant_name }}</td>
                        <td>{{ $item->qty }}</td>
                        <td class="right">{{ \App\Support\Money::rupiah($item->price) }}</td>
                        <td class="right">{{ \App\Support\Money::rupiah($item->line_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="right"><strong>Ongkir:</strong> {{ \App\Support\Money::rupiah($order->shipping_cost) }}</p>
        <p class="right"><strong>Diskon:</strong> -{{ \App\Support\Money::rupiah($order->discount) }}</p>
        <p class="right" style="font-size:18px;"><strong>Total: {{ \App\Support\Money::rupiah($order->total) }}</strong></p>
    </div>

    <div class="box" style="border-style:dashed;">
        <h3>LABEL PENGIRIMAN</h3>
        <p><strong>Pengirim:</strong> DoranMarketplace (Jl. Senopati No. 88, Jakarta Selatan)</p>
        <p><strong>Kurir:</strong> {{ $order->shipment?->courier }} {{ $order->shipment?->service }} | <strong>Resi:</strong> {{ $order->shipment?->tracking_number ?: '-' }}</p>
        <hr>
        <p><strong>Penerima:</strong> {{ $order->address['penerima'] ?? '-' }} ({{ $order->address['phone'] ?? '-' }})</p>
        <p>{{ $order->address['alamat_lengkap'] ?? '' }}, {{ $order->address['kecamatan'] ?? '' }}, {{ $order->address['kota'] ?? '' }}, {{ $order->address['provinsi'] ?? '' }} {{ $order->address['kode_pos'] ?? '' }}</p>
    </div>
</body>
</html>
