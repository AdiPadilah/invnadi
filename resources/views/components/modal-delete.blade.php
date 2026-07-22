<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="">
            @csrf
            @method('DELETE')

            <div class="modal-body text-center py-5 px-4">
                {{-- Warning Icon --}}
                <div class="modal-delete-icon mb-4">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <h5 class="modal-title mb-2" id="deleteModalLabel">Yakin ingin menghapus?</h5>
                <p class="mb-0" style="font-size:0.875rem; color:#64748b; line-height:1.7;">
                    Data yang dihapus <strong>tidak dapat dikembalikan</strong>.<br>
                    Pastikan Anda sudah yakin sebelum melanjutkan.
                </p>
            </div>

            <div class="modal-footer justify-content-center border-0 pb-5 pt-0 gap-3">
                <button type="button" class="btn btn-light px-5" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Batal
                </button>
                <button type="submit" class="btn btn-danger px-5">
                    <i class="bi bi-trash-fill"></i> Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
