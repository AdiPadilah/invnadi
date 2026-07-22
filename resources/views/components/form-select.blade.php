@props([
    'name',
    'label'       => null,
    'value'       => null,
    'disabled'    => false,
    'optionData'  => null,
    'optionLabel' => null,
    'optionValue' => null,
])

@if ($label)
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
@endif

@php $value = old($name, $value ?? ''); @endphp

<div class="input-icon-wrapper">
    <span class="input-icon"><i class="bi bi-chevron-down" style="font-size:0.75rem;"></i></span>
    <select name="{{ $name }}" id="{{ $name }}"
        class="form-select @error($name) is-invalid @enderror"
        style="padding-left:40px !important;"
        {{ $disabled ? 'disabled' : '' }}>

        <option value="">— Pilih {{ $label }} —</option>

        @foreach ($optionData as $item)
            <option value="{{ $item[$optionValue] ?? $item->$optionValue }}"
                {{ $value == ($item[$optionValue] ?? $item->$optionValue) ? 'selected' : '' }}>
                {{ $item[$optionLabel] ?? $item->$optionLabel }}
            </option>
        @endforeach
    </select>
</div>

@error($name)
    <div class="invalid-feedback d-block mt-1">
        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
    </div>
@enderror
