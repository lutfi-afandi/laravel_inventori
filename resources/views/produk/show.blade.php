@extends('layouts.kai')

@section('title')
    {{ $pageTitle }}
@endsection


@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Detail {{ $produk->nama_produk }}</h4>
            <a href="{{ route('master-data.produk.index') }}" class="text-primary">Kembali</a>
        </div>
        <div class="card-body ">
            <x-meta-item label="Nama Produk" :value="$produk->nama_produk" />
            <x-meta-item label="Kategori" :value="$produk->kategori->nama_kategori" />
            <x-meta-item label="Deskripsi Produk" :value="$produk->deskripsi_produk" />

            <div class="mt-2">
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-round btn-dark" data-bs-toggle="modal"
                        data-bs-target="#modalFormVarian" id="btnTambahVarian"> <i class="fas fa-plus"></i> Tambah Varian
                    </button>
                </div>
            </div>

            {{-- Menampilkan data varian produk --}}
            <div class="row mt-3">
                @forelse ($produk->varian as $item)
                    <div class="col-4">
                        <x-produk.card-varian :varian="$item" />
                    </div>
                @empty

                    <div class="col-6">
                        <div class="alert alert-info" style="box-shadow: none">
                            <span>Belum ada varian produk, Silahkan tambahkan varian produk baru</span>
                        </div>
                    </div>
                @endforelse
            </div>
            {{-- END data varian produk --}}
        </div>
    </div>

    <x-produk.form-variant />
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            let modalEl = $('#modalFormVarian');
            let modal = new bootstrap.Modal(modalEl);
            let $form = $('#modalFormVarian form');

            $('#btnTambahVarian').on('click', function(e) {
                $form[0].reset();
                $form.attr('action');
                $form.find('small.text-danger').text('');
                $('#modalFormVarian .modal-title').text('Tambah Varian Produk');
                modal.show();
            });

            $('.btnEditVarian').on('click', function(e) {
                let nama_varian = $(this).data('nama-varian');
                let harga_varian = $(this).data('harga-varian');
                let stok_varian = $(this).data('stok-varian');
                let action = $(this).data('action');

                $form[0].reset();
                $form.attr('action', action);

                $form.append('<input type="hidden" name="_method" value="PUT">');

                $form.find('[name="nama_varian"]').val(nama_varian);
                $form.find('[name="harga_varian"]').val(harga_varian);
                $form.find('[name="stok_varian"]').val(stok_varian);
                $form.attr('action', action);
                $form.find('small.text-danger').text('');
                $('#modalFormVarian .modal-title').text('Edit Varian Produk');

                modal.show();
            });

            $form.submit(function(e) {
                e.preventDefault();
                // alert(location)
                // return
                let formData = new FormData(this);
                $.ajax({
                    type: $form.attr('method'),
                    url: $form.attr('action'),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        swal({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 1500
                        }).then(() => {
                            modal.hide();
                            location.reload();
                        })
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        console.log(errors);


                        $form.find('small.text-danger').text('');

                        $.each(errors, function(key, value) {
                            $form.find('[name="' + key + '"]').next('small.text-danger')
                                .text(value[0]);
                        });
                    }
                });
            });

            $('.formDeleteVarian').on('submit', function(e) {
                e.preventDefault();
                const form = this;

                swal({
                    title: "Apakah anda yakin?",
                    text: "Anda tidak akan bisa mengembalikan data ini!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((isConfirm) => {
                    if (isConfirm) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
