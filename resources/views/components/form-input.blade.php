@props(['name', 'label' => null, 'value' => null, 'type' => 'text', 'disabled' => false, 'icon' => null, 'placeholder' => ''])

@php
    $value = $type === 'password' || $type === 'file' ? null : old($name, $value ?? '');
    $iconMap = [
        'email'    => 'bi-envelope',
        'password' => 'bi-lock',
        'date'     => 'bi-calendar3',
        'number'   => 'bi-hash',
        'file'     => null,
        'text'     => null,
    ];
    $autoIcon = $icon ?? ($iconMap[$type] ?? null);
@endphp

@if ($label)
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
@endif

@if ($type === 'file')
    <div class="input-group">
        <span class="input-group-text" style="background:#f8fafc;border-right:none;border-radius:10px 0 0 10px !important;">
            <i class="bi bi-paperclip" style="color:#94a3b8;"></i>
        </span>
        <input type="file" id="{{ $name }}" name="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror"
            {{ $disabled ? 'disabled' : '' }}
            style="border-left:none !important; border-radius: 0 10px 10px 0 !important;">
        @error($name)
            <div class="invalid-feedback d-block mt-1">
                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
            </div>
        @enderror
    </div>
@elseif ($autoIcon)
    <div class="input-icon-wrapper">
        <span class="input-icon"><i class="bi {{ $autoIcon }}"></i></span>
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            {{ $disabled ? 'disabled' : '' }}>
        @error($name)
            <div class="invalid-feedback d-block mt-1">
                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
            </div>
        @enderror
    </div>
@else
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
        class="form-control @error($name) is-invalid @enderror"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        {{ $disabled ? 'disabled' : '' }}>
    @error($name)
        <div class="invalid-feedback d-block mt-1">
            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
        </div>
    @enderror
@endif
