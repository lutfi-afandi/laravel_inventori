@extends('layouts.kai')
@section('title')
    {{ $pageTitle }}
@endsection
<!--ini sebelumnya di stok barang selesai-->
@section('content')
    <div class="card">
        <div class="card-body py-5">
            <div class="row align-items-center">
                {{-- filter --}}
                <div class="row col-9 justify-content-between">
                    <div class="col-1">
                        <x-per-page-option />
                    </div>
                    <div class="col-8">
                        <x-filter-by-field term="search" placeholder="Cari Produk ...   " />
                    </div>
                    <div class="col-2">
                        <x-filter-by-options :options="$kategori" term="kategori" field="nama_kategori"
                            defaultValue="Semua Kategori" />
                    </div>
                </div>

                {{-- stok minim --}}
                <div class="col-2"></div>

                {{-- reset --}}
                <div class="col-1">
                    <x-button-reset-filter route="master-data.stok-barang.index" />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mt-5">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>SKU</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Kartu Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produk as $index =>$item)
                            <tr>
                                <th class="text-center">{{ $index + 1 }}</th>
                                <td>{{ $item['nomor_sku'] }}</td>
                                <td>{{ $item['produk'] }}</td>
                                <td>{{ $item['kategori'] }}</td>
                                <td>{{ number_format($item['stok']) }}</td>
                                <td>Rp. {{ number_format($item['harga']) }}</td>
                                <td>
                                    <x-kartu-stok nomor_sku="{{ $item['nomor_sku'] }}" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Data Kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
