@extends('layouts.app')
@section('title', $order->order_number)
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-start">
        <div><div class="text-secondary">Pesanan</div><h1 class="h3">{{ $order->order_number }}</h1></div>
        <span class="badge {{ $order->order_status === \App\Enums\OrderStatus::Cancelled ? 'text-bg-secondary' : 'text-bg-info' }} status-badge">{{ $order->order_status->label() }}</span>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <div class="card"><div class="card-body">
                <h2 class="h5">Item</h2>
                <table class="table">
                    <tbody>
                        @foreach($order->items as $item)
                            <tr><td>{{ $item->product_name }}<div class="small text-secondary">{{ $item->sku }}</div></td><td>{{ $item->quantity }} {{ $item->unit }}</td><td class="text-end">Rp{{ number_format($item->line_total, 0, ',', '.') }}</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th colspan="2">Subtotal</th><th class="text-end">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</th></tr>
                        <tr><th colspan="2">Ongkir</th><th class="text-end">Rp{{ number_format($order->delivery_fee, 0, ',', '.') }}</th></tr>
                        <tr><th colspan="2">Total</th><th class="text-end">Rp{{ number_format($order->total, 0, ',', '.') }}</th></tr>
                    </tfoot>
                </table>
                @if($order->canPay())
                    <form method="post" action="{{ route('payments.initialize', $order) }}">
                        @csrf
                        <button class="btn btn-brand">Bayar / lanjutkan pembayaran</button>
                    </form>
                @endif
                @if($order->canCancel())
                    <div class="mt-4">
                        <p class="small text-secondary">Pembatalan mandiri hanya tersedia sebelum pembayaran dan sebelum konfirmasi admin untuk COD. Jika sudah membayar, jangan batalkan pesanan; hubungi toko jika status belum berubah.</p>
                        <form method="post" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Pastikan Anda belum membayar. Batalkan pesanan ini?')">
                            @csrf
                            <label class="form-label" for="cancel-reason">Alasan pembatalan</label>
                            <input id="cancel-reason" class="form-control mb-2" name="reason" value="{{ old('reason') }}" minlength="5" maxlength="500" placeholder="Tuliskan alasan pembatalan (minimal 5 karakter)" required>
                            <button class="btn btn-outline-danger">Batalkan pesanan</button>
                        </form>
                    </div>
                @endif
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3"><div class="card-body">
                <h2 class="h5">Status</h2>
                <p>Pembayaran: <strong>{{ $order->payment_status->label() }}</strong></p>
                <p>Pemenuhan: <strong>{{ $order->fulfillment_status->label() }}</strong></p>
                <p>Metode: {{ $order->payment_method === 'midtrans' ? 'Midtrans' : 'COD (bayar saat diterima)' }} &middot; {{ $order->fulfillment_method === 'pickup' ? 'Ambil di toko' : 'Diantar' }}</p>
                @if($order->order_status === \App\Enums\OrderStatus::Cancelled)
                    <div class="alert alert-secondary mb-0">Pesanan dibatalkan. Pembayaran tidak dapat dilanjutkan. Jika dana sudah terlanjur terkirim, hubungi toko untuk pemeriksaan.</div>
                @elseif($order->order_status === \App\Enums\OrderStatus::Exception)
                    <div class="alert alert-warning mb-0">Pesanan memerlukan pemeriksaan admin. Hubungi toko untuk tindak lanjut pembayaran dan pesanan.</div>
                @elseif($order->order_status === \App\Enums\OrderStatus::Completed)
                    <div class="alert alert-success mb-0">Pesanan selesai. Terima kasih sudah berbelanja.</div>
                @elseif($order->payment_status === \App\Enums\PaymentStatus::Challenge)
                    <div class="alert alert-warning mb-0">Pembayaran sedang diperiksa oleh penyedia pembayaran. Tunggu hasil verifikasi atau hubungi toko.</div>
                @elseif(in_array($order->payment_status, [\App\Enums\PaymentStatus::Refunded, \App\Enums\PaymentStatus::PartiallyRefunded], true))
                    <div class="alert alert-info mb-0">Pengembalian dana telah dicatat. Hubungi toko untuk rincian tindak lanjut pesanan.</div>
                @elseif($order->payment_method === 'midtrans')
                    <div class="alert alert-info mb-0">Pembayaran Midtrans diverifikasi otomatis, tanpa konfirmasi pembayaran manual dari admin. Setelah terverifikasi lunas, admin menyiapkan pesanan. Jika baru membayar, muat ulang halaman beberapa saat lagi.</div>
                @elseif($order->order_status === \App\Enums\OrderStatus::AwaitingConfirmation)
                    <div class="alert alert-info mb-0">Pesanan COD menunggu konfirmasi admin. Setelah dikonfirmasi, pesanan disiapkan dan pembayaran dilakukan saat diterima.</div>
                @else
                    <div class="alert alert-info mb-0">Pesanan COD sudah dikonfirmasi. Admin menyiapkan pesanan; pembayaran dilakukan saat diterima dan dicatat oleh admin.</div>
                @endif
                @if(!$order->canCancel() && in_array($order->order_status, [\App\Enums\OrderStatus::Confirmed, \App\Enums\OrderStatus::Processing], true))
                    <p class="small text-secondary mt-3 mb-0">Pembatalan mandiri sudah ditutup. Untuk permintaan pembatalan atau pengembalian dana, hubungi toko.</p>
                @endif
            </div></div>
            @if(config('pangkonan.business.whatsapp'))
                <a target="_blank" rel="noopener" class="btn btn-success w-100" href="https://wa.me/{{ preg_replace('/\D/', '', config('pangkonan.business.whatsapp')) }}?text={{ urlencode('Halo, saya ingin bertanya tentang pesanan '.$order->order_number) }}">Tanya via WhatsApp</a>
            @endif
        </div>
    </div>
</div>
@endsection
