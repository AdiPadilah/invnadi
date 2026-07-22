<div class="row mb-3">
    <x-form-input label="Nama Lokasi" name="nama_lokasi" :value="$lokasi->nama_lokasi" />
</div>

<div class="mt-4">
    <x-primary-button class="btn btn-primary me-2">
        {{ isset($update) ? __('Update') : __('Simpan') }}
    </x-primary-button>
    
    <x-tombol-kembali href="{{ route('lokasi.index') }}" />
</div>
