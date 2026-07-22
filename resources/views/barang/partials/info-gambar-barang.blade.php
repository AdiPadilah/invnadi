<div class="p-2 rounded-4" style="background:#fff; border:1px solid #f1f5f9; box-shadow:0 4px 20px rgba(0,0,0,0.03);">
    @if ($barang->gambar)
        <div style="width:100%; height:290px; border-radius:12px; overflow:hidden;">
            <img src="{{ asset('gambar-barang/' . $barang->gambar) }}" 
                 alt="{{ $barang->nama_barang }}" 
                 style="width:100%; height:100%; object-fit:cover; display:block; transition: transform 0.3s; image-rendering: -webkit-optimize-contrast; image-rendering: auto;"
                 onmouseover="this.style.transform='scale(1.03)'"
                 onmouseout="this.style.transform='scale(1)'">
        </div>
    @else
        <div class="d-flex flex-column align-items-center justify-content-center" 
             style="height: 290px; background:#f8fafc; border-radius:12px; border: 2px dashed #e2e8f0;">
            <i class="bi bi-image text-muted" style="font-size:3rem; margin-bottom:12px;"></i>
            <span class="text-muted fw-600" style="font-size:0.85rem;">Tidak Ada Gambar</span>
        </div>
    @endif
</div>
