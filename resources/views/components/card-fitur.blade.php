@props(['icon', 'iconCls', 'judul', 'deskripsi'])

<div class="col-md-4 reveal">
    <div class="feature-card-new">
        <div class="feature-icon-box {{ $iconCls }}">
            <i class="bi {{ $icon }}"></i>
        </div>
        <h3 class="feature-card-title">{{ $judul }}</h3>
        <p class="feature-card-desc">{{ $deskripsi }}</p>
    </div>
</div>
