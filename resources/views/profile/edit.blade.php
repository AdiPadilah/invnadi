<x-main-layout title-page="Profil">
    <x-slot name="header">Profil Saya</x-slot>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            Informasi profil berhasil diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            Kata sandi berhasil diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Profile Header Card --}}
        <div class="col-12">
            <div class="card" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; border: none;">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="profile-avatar-lg" style="background:transparent; padding:0; overflow:hidden; box-shadow: 0 8px 24px rgba(0,0,0,0.25);">
                            @role('admin')
                                <img src="{{ asset('images/avatar-admin.jpg') }}" alt="Avatar Admin"
                                     style="width:80px; height:80px; object-fit:cover; object-position:center 8%; border-radius:50%; display:block; border: 3px solid rgba(255,255,255,0.4); image-rendering: -webkit-optimize-contrast; image-rendering: auto;">
                            @else
                                <img src="{{ asset('images/avatar-petugas.jpg') }}" alt="Avatar Petugas"
                                     style="width:80px; height:80px; object-fit:cover; object-position:center 12%; border-radius:50%; display:block; border: 3px solid rgba(255,255,255,0.4); image-rendering: -webkit-optimize-contrast; image-rendering: auto;">
                            @endrole
                        </div>
                        <div>
                            <h4 style="font-weight:800; margin:0; letter-spacing:-0.03em;">{{ $user->name }}</h4>
                            <p style="opacity:0.75; margin:4px 0 0; font-size:0.9rem;">{{ $user->email }}</p>
                            <span class="badge mt-2" style="background:rgba(255,255,255,0.2); color:white; font-size:0.75rem;">
                                @role('admin') 👑 Admin @else 👤 Staff @endrole
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Update Profile Info --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-person-fill text-primary"></i>
                    <div>
                        <h5 class="mb-0">Informasi Profil</h5>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-4">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">Alamat Email</label>
                            <div class="input-icon-wrapper">
                                <span class="input-icon"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Update Password --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock-fill text-success"></i>
                    <div>
                        <h5 class="mb-0">Ubah Kata Sandi</h5>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                            <div class="input-icon-wrapper">
                                <span class="input-icon"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                       id="current_password" name="current_password" placeholder="••••••••" required>
                            </div>
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback d-block mt-1"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Kata Sandi Baru</label>
                            <div class="input-icon-wrapper">
                                <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                       id="new_password" name="password" placeholder="Min. 8 karakter" required>
                            </div>
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback d-block mt-1"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <div class="input-icon-wrapper">
                                <span class="input-icon"><i class="bi bi-shield-check"></i></span>
                                <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                                       id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru" required>
                            </div>
                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback d-block mt-1"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg"></i> Perbarui Kata Sandi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="col-12">
            <div class="card" style="border: 1px solid #fee2e2;">
                <div class="card-header" style="background: #fff5f5; border-bottom-color: #fee2e2;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                        <h5 class="mb-0 text-danger">Zona Berbahaya</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between gap-4">
                        <div>
                            <p class="mb-1 fw-600" style="font-size:0.9rem;">Hapus Akun Saya</p>
                            <p class="mb-0 text-muted" style="font-size:0.825rem;">
                                Setelah dihapus, semua data akun akan hilang permanen dan tidak dapat dipulihkan.
                            </p>
                        </div>
                        <button type="button" class="btn btn-danger flex-shrink-0"
                                data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
                            <i class="bi bi-person-x-fill"></i> Hapus Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Account Modal --}}
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content">
                @csrf
                @method('delete')
                <div class="modal-body text-center py-5 px-4">
                    <div class="modal-delete-icon mb-4" style="background:#fee2e2; color:#ef4444;">
                        <i class="bi bi-person-x-fill"></i>
                    </div>
                    <h5 class="modal-title mb-2">Hapus akun secara permanen?</h5>
                    <p style="font-size:0.875rem; color:#64748b; line-height:1.7; margin-bottom:24px;">
                        Tindakan ini <strong>tidak dapat dibatalkan</strong>. Masukkan kata sandi untuk konfirmasi.
                    </p>
                    <div class="text-start">
                        <label for="delete_password" class="form-label">Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <span class="input-icon"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                   id="delete_password" name="password" placeholder="Masukkan kata sandi" required>
                        </div>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback d-block mt-1"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-5 pt-0 gap-3">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash-fill"></i> Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-main-layout>
