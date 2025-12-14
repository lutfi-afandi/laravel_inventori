<div>
    <!-- Modal -->
    <div class="modal fade" id="modalFormVarian" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="formVarianLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="formVarianLabel">Form Varian Produk</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" name="produk_id" value="{{ $produk_id ?? '' }}">
                            <label for="nama_varian" class="form-label">Nama Varian</label>
                            <input type="text" class="form-control" id="nama_varian" name="nama_varian"
                                value="{{ old('nama_varian', $nama_varian ?? '') }}">
                            <small class="text-danger"></small>
                        </div>
                        {{-- harga --}}
                        <div class="form-group">
                            <label for="harga_varian" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga_varian" name="harga_varian"
                                value="{{ old('harga_varian', $harga_varian ?? '') }}">
                            <small class="text-danger"></small>
                        </div>

                        {{-- stok --}}
                        <div class="form-group">
                            <label for="stok_varian" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok_varian" name="stok_varian"
                                value="{{ old('stok_varian', $stok_varian ?? '') }}">
                            <small class="text-danger"></small>
                        </div>

                        {{-- file gambar varian --}}
                        <div class="form-group">
                            <label for="gambar_varian" class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="gambar_varian" name="gambar_varian"
                                value="{{ old('gambar_varian', $gambar_varian ?? '') }}">
                            <small class="text-danger"></small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

</div>
