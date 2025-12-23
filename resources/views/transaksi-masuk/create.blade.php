@extends('layouts.kai')
@section('title', $pageTitle)

@section('content')
    <div class="card py-5">
        <div class="card-body">

            {{-- form --}}
            <div class="row col-12 justify-content-beetween" id="form-add-produk">
                <div class="alert alert-danger" id="alert-danger"></div>
                <div class="row">
                    <div class="form-group w-25">
                        <label for="pengirim" class="form-label">Pengirim</label>
                        <input type="text" class="form-control" id="pengirim" name="pengirim">
                    </div>
                    <div class="form-group w-25">
                        <label for="kontak" class="form-label">Kontak</label>
                        <input type="text" class="form-control" id="kontak" name="kontak">
                    </div>
                    <div class="form-group mt-1">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" cols="30" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <form action="" method="GET" id="form-add-produk">

                    <div class="row mt-5">
                        <div class="col-4">
                            <select name="" id="select-produk" class="form-control border py-3"
                                width="100%"></select>
                        </div>
                        <div class="col-2">
                            <input type="text" class="form-control" id="nomor_batch" name="nomor_batch"
                                placeholder="Nomor Batch">
                        </div>
                        <div class="col-2">
                            <input type="number" name="qty" id="qty" class="form-control" placeholder="qty">
                        </div>
                        <div class="col-2">
                            <input type="number" name="harga" id="harga" class="form-control" placeholder="harga">
                        </div>
                        <div class="col-2">
                            <button type="submit" class="btn btn-dark btn-round w-100" id="btn-add">Submit</button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- tabel --}}
            <table class="table mt-5" id="table-produk">
                <thead>
                    <tr>
                        <th class="text-center" width="15px">No</th>
                        <th>Produk</th>
                        <th>Batch</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Sub Total</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr>
                        <th colspan="6" class="text-end">Grand Total</th>
                        <th id="grand-total">0</th>
                    </tr>
                    <tr>
                        <th colspan="7">
                            <form id="form-transaksi" class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                            </form>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#alert-danger').hide();

            const numberFormat = new Intl.NumberFormat('id-ID');
            let selectedOption = {};
            let selectedProduk = [];

            $('#select-produk').select2({
                placeholder: 'Pilih Produk',
                delay: 250,
                allowClear: true,
                theme: 'bootstrap-5',
                ajax: {
                    url: "{{ route('get-data.varian-produk') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.map(item => ({
                                id: item.id,
                                text: item.text,
                                nomor_sku: item.nomor_sku
                            }))
                        };
                    }
                }
            });

            $('#select-produk').on('select2:select', function(e) {
                selectedOption = e.params.data;
            });

            $('#form-add-produk').on('submit', function(e) {
                e.preventDefault();

                let qty = parseInt($('#qty').val());
                let harga = parseInt($('#harga').val());
                let nomor_batch = $('#nomor_batch').val();

                if (!selectedOption.id || !qty || !harga || !nomor_batch) {
                    swal({
                        icon: 'warning',
                        title: 'Perhatian...',
                        text: 'Input belum lengkap',
                        timer: 2000,
                    });
                    return;
                }

                // lanjut proses submit di sini
                if (qty < 1 || harga < 1) {
                    swal({
                        icon: 'warning',
                        title: 'Perhatian...',
                        text: 'Harga dan Qty tidak boleh < 1',
                        timer: 2000,
                    });
                    return;
                }

                let subTotal = qty * harga;

                let existingItem = selectedProduk.find(item => item.nomor_sku === selectedOption.nomor_sku);

                if (existingItem) {
                    existingItem.qty = parseInt(existingItem.qty) + parseInt(qty);
                    existingItem.harga = parseInt(harga);
                    existingItem.subTotal = existingItem.qty * existingItem.harga;
                } else {
                    selectedProduk.push({
                        text: selectedOption.text,
                        nomor_sku: selectedOption.nomor_sku,
                        'qty': qty,
                        'harga': harga,
                        'subTotal': subTotal,
                        'nomor_batch': nomor_batch
                    })

                }

                renderTable();

                $('#select-produk').val(null).trigger('change');
                $('#qty').val('');
                $('#harga').val('');
                $('#nomor_batch').val('');
            });

            function renderTable() {
                //
                let tableBody = $('#table-produk tbody');
                tableBody.empty();
                selectedProduk.forEach((item, index) => {
                    let row = `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td class="">${item.text}</td>
                            <td class="">${item.nomor_batch}</td>
                            <td class="">${item.qty}</td>
                            <td class="">Rp. ${numberFormat.format(item.harga)}</td>
                            <td class="">Rp. ${numberFormat.format(item.subTotal)}</td>
                            <td>
                                <button class="btn btn-danger btn-round btn-delete btn-icon btn-sm" data-nomor-sku="${item.nomor_sku}">
                                    <i class="fa fa-trash"></i>
                                </button></td>
                        </tr>
                    `;
                    tableBody.append(row);
                })

                $(document).on('click', '.btn-delete', function() {
                    let nomorSku = $(this).data('nomor-sku');
                    selectedProduk = selectedProduk.filter(item => item.nomor_sku !== nomorSku);
                    renderTable();
                });

                if (selectedProduk.length === 0) {
                    tableBody.append(`<tr><td colspan="7" class="text-center">Tidak ada data produ</td></tr>`);
                }

                // buat grand total
                let grandTotal = selectedProduk.reduce((total, item) => total + item.subTotal, 0);
                $('#grand-total').text(numberFormat.format(grandTotal));
            }

            renderTable();

            $('#form-transaksi').on('submit', function(e) {
                e.preventDefault();

                pengirim = $('#pengirim').val();
                kontak = $('#kontak').val();
                keterangan = $('#keterangan').val();
                if (selectedProduk.length === 0) {
                    swal({
                        icon: 'warning',
                        title: 'Perhatian...',
                        text: 'Tidak ada produk yang dipilih',
                        timer: 2000,
                    });
                    return;
                }

                $.ajax({
                    method: "POST",
                    url: "{{ route('transaksi-masuk.store') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        pengirim: pengirim,
                        kontak: kontak,
                        keterangan: keterangan,
                        items: selectedProduk
                    },
                    dataType: "json",
                    success: function(response) {

                        if (response.success) {
                            window.location.href = response.redirect_url;
                        }

                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        console.log(errors);
                        if (errors) {
                            renderError(errors);
                        }

                    }
                });

            });

            function renderError(errors) {
                let alertBox = $('#alert-danger');
                alertBox.empty();
                alertBox.show();
                Object.values(errors).forEach(error => {
                    error.forEach(msg => {
                        alertBox.append(`<p>${msg}</p>`)
                    })
                })
            }
        });
    </script>
@endpush
