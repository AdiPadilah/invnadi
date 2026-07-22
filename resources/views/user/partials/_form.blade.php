<div class="row mb-3">
    <x-form-input label="Nama Lengkap" name="name" :value="$user->name" />
</div>

<div class="row mb-3">
    <x-form-input label="Alamat Email" name="email" :value="$user->email" type="email" />
</div>

<div class="row mb-3">
    <x-form-input label="Password" name="password" type="password" />
</div>

<div class="row mb-3">
    <x-form-input label="Konfirmasi Password" name="password_confirmation" type="password" />
</div>

{{-- Dropdown Pilih Role --}}
<div class="row mb-3">
    <div class="col-12">
        <label for="role" class="form-label fw-semibold">Role Pengguna <span class="text-danger">*</span></label>
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="" disabled {{ old('role', isset($update) ? '' : '') == '' ? 'selected' : '' }}>-- Pilih Role --</option>
            @foreach ($roles as $role)
                <option value="{{ $role->name }}"
                    {{ old('role', isset($update) && $user->hasRole($role->name) ? $role->name : '') == $role->name ? 'selected' : '' }}>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-4">
    <x-primary-button class="btn btn-primary me-2">
        {{ isset($update) ? __('Update') : __('Simpan') }}
    </x-primary-button>
    
    <x-tombol-kembali href="{{ route('user.index') }}" />
</div>
