@extends('layouts.kai')

@section('title')
    {{ $pageTitle }}
@endsection


@section('content')
    <div class="card">
        <div class="card-body py-5">
            <div class="row align-items-center">
                {{-- filter --}}
                <div class="row col-10 align-items-center justify-content-between">
                    <div class="col-1">
                        <x-per-page-option />
                    </div>
                    <div class="col-8">
                        <x-filter-by-field term="search" placeholder="Cari Produk" />
                    </div>
                    <div class="col-2">
                        <x-button-reset-filter route="master-data.produk.index" />
                    </div>

                </div>

                {{-- add produk --}}
                <div class="col-2 d-flex justify-content-end">
                    <x-produk.form-produk />
                </div>
            </div>
            <table class="table mt-5">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5px">No</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="text-center" style="width: 10px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produks as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <a href="{{ route('master-data.produk.show', $item->id) }}"
                                    class="text-decoration-none">{{ $item->nama_produk }}</a>
                            </td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                <div class="d-flex align-item-center gap-1">
                                    <x-produk.form-produk id="{{ $item->id }}" />
                                    <x-confirm-delete id="{{ $item->id }}" :route="'master-data.produk.destroy'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center"> Data Produk Kosong</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $produks->links() }}
        </div>
    </div>
@endsection
