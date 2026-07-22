<div class="row">
    @php
    $cards = [
        [
            'text' => 'TOTAL BARANG',
            'total' => $jumlahBarang,
            'route' => 'barang.index',
            'icon' => 'bi-box-seam',
            'color' => 'primary',
        ],
        [
            'text' => 'TOTAL KATEGORI',
            'total' => $jumlahKategori,
            'route' => 'kategori.index',
            'icon' => 'bi-tag',
            'color' => 'secondary',
        ],
        [
            'text' => 'TOTAL LOKASI',
            'total' => $jumlahLokasi,
            'route' => 'lokasi.index',
            'icon' => 'bi-geo-alt',
            'color' => 'success',
        ],
        [
            'text' => 'TOTAL USER',
            'total' => $jumlahUser,
            'route' => 'user.index',
            'icon' => 'bi-people',
            'color' => 'danger',
        ],
    ];
    @endphp

    @foreach ($cards as $card)
        @php
        $text = $card['text'];
        $route = $card['route'];
        $total = $card['total'];
        $icon = $card['icon'];
        $color = $card['color'];
        @endphp

        @if ($text == 'TOTAL USER')
            @role('admin')
                <x-kartu-total :text="$text" :route="$route" :total="$total" :icon="$icon" :color="$color" />
            @endrole
        @else
            <x-kartu-total :text="$text" :route="$route" :total="$total" :icon="$icon" :color="$color" />
        @endif
    @endforeach
</div>
