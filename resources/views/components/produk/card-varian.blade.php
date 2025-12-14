<div>
    <div class="card">
        <div class="card-body">
            <img src="{{ asset('storage/varian-produk/' . $varian->gambar_varian) }}" alt="{{ $varian->nama_varian }}"
                style="max-height:300px; object-fit:cover;width:100%;height:100%" class="img-fluid mb-2">
            <x-meta-item label="Nomor SKU" :value="$varian->nomor_sku" />
            <x-meta-item label="Nama Varian" :value="$varian->nama_varian" />
            <x-meta-item label="Harga" :value="'Rp. ' . number_format($varian->harga_varian)" />
            <x-meta-item label="Stok" value="{{ $varian->stok_varian }} pcs" />
        </div>
        <div class="card-footer d-flex justify-content-beetween align-items-center gap-1">
            <div class="w-100">
                <button type="button" class="btn btn-round btn-outline-primary btnEditVarian btn-sm"
                    data-id="{{ $varian->id }}" data-nama-varian="{{ $varian->nama_varian }}"
                    data-harga-varian="{{ $varian->harga_varian }}" data-stok-varian="{{ $varian->stok_varian }}"
                    data-action="{{ route('master-data.varian-produk.update', $varian->id) }}">
                    Edit
                </button>
            </div>
            <form action="{{ route('master-data.varian-produk.destroy', $varian->id) }}" class="formDeleteVarian"
                method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-round btn-outline-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
</div>
