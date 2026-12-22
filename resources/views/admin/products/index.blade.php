@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('content')
<div class="container py-4">
    @include('admin._nav')
    <div class="d-flex justify-content-between"><h1>Produk</h1><a class="btn btn-brand" href="{{ route('admin.products.create') }}">Tambah produk</a></div>
    <p class="text-secondary mt-2">Untuk membatalkan arsip, klik Pulihkan (Unarsip) pada produk. Periksa data dan stok, centang Produk aktif, lalu klik Simpan agar produk tampil kembali di katalog.</p>
    <div class="table-responsive mt-3">
        <table class="table align-middle">
            <thead><tr><th>SKU</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->sku }}</td><td>{{ $product->name }}</td>
                        <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock_on_hand }} ({{ $product->stock_reserved }} dicadangkan)</td>
                        <td>{{ $product->trashed() ? 'diarsipkan' : ($product->is_active ? 'aktif' : 'nonaktif') }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                            @if($product->trashed())
                                <form method="post" action="{{ route('admin.products.restore', $product) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Pulihkan (Unarsip)</button>
                                </form>
                            @else
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Arsipkan produk?')">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-outline-danger">Arsip</button>
                                </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection
