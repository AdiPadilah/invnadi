<x-main-layout title-page="Detail Barang">
    <x-slot name="header">Detail Barang</x-slot>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Informasi Barang</h5>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                @endauth
                <x-tombol-kembali href="{{ route('barang.index') }}" class="btn btn-sm btn-light" />
            </div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    @include('barang.partials.info-gambar-barang')
                </div>
                <div class="col-md-8">
                    @include('barang.partials.info-data-barang')
                </div>
            </div>
        </div>
    </div>

    {{-- QR Code Card --}}
    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-qr-code text-primary"></i>
            <h5 class="mb-0">QR Code Barang</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center g-4">
                <div class="col-md-4 text-center">
                    <div id="qrcode" class="d-inline-block p-2 border rounded bg-white"></div>
                    <div class="mt-2 small text-muted">Scan untuk melihat detail barang</div>
                </div>
                <div class="col-md-8">
                    <p class="mb-1"><strong>Kode Barang:</strong> <code>{{ $barang->kode_barang }}</code></p>
                    <p class="mb-1"><strong>Nama Barang:</strong> {{ $barang->nama_barang }}</p>
                    <p class="mb-3"><strong>Lokasi:</strong> {{ $barang->lokasi->nama_lokasi ?? '-' }}</p>
                    <button onclick="printQR()" class="btn btn-outline-primary btn-sm me-2">
                        <i class="bi bi-printer me-1"></i> Print QR Code
                    </button>
                    <button onclick="downloadQR()" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-download me-1"></i> Download QR Code
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>

{{-- QRCode.js --}}
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    // QR Code URL dinamis mengikuti Host/IP yang sedang diakses
    let currentHost = window.location.host;
    const localIp = "{{ gethostbyname(gethostname()) }}";
    
    if (currentHost.includes('localhost') || currentHost.includes('127.0.0.1')) {
        const port = window.location.port ? ':' + window.location.port : ':8000';
        if (localIp && localIp !== '127.0.0.1') {
            currentHost = localIp + port;
        }
    }
    const qrUrl = window.location.protocol + "//" + currentHost + "/barang/{{ $barang->id }}";

    const qr = new QRCode(document.getElementById("qrcode"), {
        text: qrUrl,
        width: 180,
        height: 180,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    function printQR() {
        const canvas = document.querySelector('#qrcode canvas');
        if (!canvas) { alert('QR Code belum siap, coba lagi.'); return; }
        const win = window.open('', '_blank');
        win.document.write(`
            <html><head><title>QR Code - {{ $barang->nama_barang }}</title></head>
            <body style="text-align:center;font-family:sans-serif;padding:30px;">
                <h3>{{ $barang->nama_barang }}</h3>
                <p>Kode: <strong>{{ $barang->kode_barang }}</strong></p>
                <img src="${canvas.toDataURL()}" style="width:200px;height:200px;"><br>
                <p style="font-size:12px;color:#666;">{{ $barang->lokasi->nama_lokasi ?? '' }}</p>
                <script>window.onload=()=>{window.print();}<\/script>
            </body></html>
        `);
        win.document.close();
    }

    function downloadQR() {
        const canvas = document.querySelector('#qrcode canvas');
        if (!canvas) { alert('QR Code belum siap, coba lagi.'); return; }
        const a = document.createElement('a');
        a.download = 'QR-{{ $barang->kode_barang }}.png';
        a.href = canvas.toDataURL();
        a.click();
    }
</script>
