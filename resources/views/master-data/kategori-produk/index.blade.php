@extends('layouts.kai')

@section('title', $pageTitle)

@section('content')
    <div class="card">
        <div class="card-body py-5">

            <div class="row">
                <div class="row col-md-10 align-items-center justify-content-between">

                    <div class="col-md-1">
                        <x-per-page-option></x-per-page-option>
                    </div>
                    <div class="col-md-9">
                        <x-filter-by-field term="search" placeholder="Cari Kategori Produk" />
                    </div>
                    <div class="col-md-1">
                        <x-button-reset-filter route="master-data.kategori-produk.index" />
                    </div>
                </div>
                <div class="col-md-2 d-flex justify-content-end">
                    <x-kategori-produk.form-kategori-produk />
                </div>
            </div>

            <table class="table mt-5">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5px">No</th>
                        <th>Nama Kategori</th>
                        <th class="text-center" style="width: 10px">Opsi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>
                                <div class="d-flex align-item-center gap-1">
                                    {{-- gini OK --}}
                                    <x-kategori-produk.form-kategori-produk id="{{ $item->id }}" />
                                    {{-- gini juga OK kaya binding --}}
                                    {{-- <x-kategori-produk.form-kategori-produk :id="$item->id" /> --}}

                                    {{-- hapus --}}
                                    <x-confirm-delete id="{{ $item->id }}" :route="'master-data.kategori-produk.destroy'" />
                                </div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center"> Data Kategori Kosong</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $kategori->links() }}
        </div>
    </div>


@endsection
