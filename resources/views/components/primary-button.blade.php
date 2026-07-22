<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary']) }}>
    <i class="bi bi-check-lg"></i>
    {{ $slot }}
</button>
