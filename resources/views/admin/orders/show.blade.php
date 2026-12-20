@extends('layouts.admin')
@section('title', $order->order_number)
@section('content')
<div class="container py-4">
    @include('admin._nav')
    <h1 class="h3">{{ $order->order_number }}</h1>
    <p>{{ $order->user->name }} &middot; {{ $order->recipient_phone }} &middot; Rp{{ number_format($order->total, 0, ',', '.') }}</p>
    <p>Pesanan: <strong>{{ $order->order_status->label() }}</strong> &middot; Pembayaran: <strong>{{ $order->payment_status->label() }}</strong> &middot; Pemenuhan: <strong>{{ $order->fulfillment_status->label() }}</strong></p>
    @if($order->exception_reason)
        <div class="alert alert-danger">{{ $order->exception_reason }}</div>
    @endif
    @if($order->payment_method === 'midtrans')
        <div class="alert alert-info">Pembayaran Midtrans diverifikasi otomatis. Pesanan dapat diproses setelah pembayaran terverifikasi lunas.</div>
    @endif
    <div class="d-flex flex-wrap gap-2 mb-4">
        @if($order->payment_method === 'cod' && $order->order_status === \App\Enums\OrderStatus::AwaitingConfirmation)
            <form method="post" action="{{ route('admin.orders.confirm-cod', $order) }}">
                @csrf
                <button class="btn btn-brand">Konfirmasi COD</button>
            </form>
        @endif
        @if($order->payment_method === 'cod' && !$order->cod_received_at && in_array($order->order_status, [\App\Enums\OrderStatus::Confirmed, \App\Enums\OrderStatus::Processing], true))
            <form method="post" action="{{ route('admin.orders.receive-cod', $order) }}" onsubmit="return confirm('Uang COD sudah benar-benar diterima?')">
                @csrf
                <button class="btn btn-outline-success">Catat uang COD diterima</button>
            </form>
        @endif
        @if(in_array($order->order_status, [\App\Enums\OrderStatus::Confirmed, \App\Enums\OrderStatus::Processing], true) && ($order->payment_method === 'cod' || $order->payment_status === \App\Enums\PaymentStatus::Paid))
            <form class="d-flex gap-2" method="post" action="{{ route('admin.orders.fulfillment', $order) }}">
                @csrf
                <select class="form-select" name="status" aria-label="Status pemenuhan">
                    @foreach(\App\Enums\FulfillmentStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($order->fulfillment_status === $status)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary">Ubah status</button>
            </form>
        @endif
    </div>
    <table class="table">
        <thead><tr><th>Produk</th><th>Qty</th><th>Total</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>Rp{{ number_format($item->line_total, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <h2 class="h5 mt-4">Histori</h2>
    <ul class="list-group">
        @forelse($order->histories as $history)
            <li class="list-group-item"><strong>{{ $history->state_type }}</strong>: {{ $history->from_status ?: '—' }} &rarr; {{ $history->to_status }} <span class="text-secondary">({{ $history->source }}, {{ $history->created_at }})</span><br>{{ $history->reason }}</li>
        @empty
            <li class="list-group-item text-secondary">Belum ada histori.</li>
        @endforelse
    </ul>
</div>
@endsection
