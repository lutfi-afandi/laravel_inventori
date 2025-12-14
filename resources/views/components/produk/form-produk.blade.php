<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-round {{ $id ? 'btn-primary btn-icon' : 'btn-dark' }}" data-bs-toggle="modal"
        data-bs-target="#formProduk{{ $id ?? '' }}">
        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            <span>Produk Baru</span>
        @endif
    </button>

    <!-- Modal -->
    <div class="modal fade" id="formProduk{{ $id ?? '' }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="formProdukLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ $action }}" method="POST">
                @csrf
                @if ($id)
                    @method('PUT')
                @endif
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="formProdukLabel">Form Produk</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="kategori_produk_id" class="form-label">Kategori Produk</label>
                            <select type="text" class="form-control" id="kategori_produk_id"
                                name="kategori_produk_id">
                                <option value="">Pilih Kategori Produk</option>
                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('kategori_produk_id', $kategori_produk_id ?? '') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_produk_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                                value="{{ old('nama_produk', $nama_produk ?? '') }}">
                            @error('nama_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="deskripsi_produk" class="form-label">Deskripsi Produk</label>
                            <textarea type="text" class="form-control" id="deskripsi_produk" name="deskripsi_produk"
                                value="{{ old('deskripsi_produk', $deskripsi_produk ?? '') }}">
                                {{ old('deskripsi_produk', $deskripsi_produk ?? '') }}
                            </textarea>
                            @error('deskripsi_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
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
