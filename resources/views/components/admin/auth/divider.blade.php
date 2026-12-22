@props([
    'text' => 'or',
])

<div class="position-relative">
    <hr>

    <div class="position-absolute top-50 start-50 translate-middle bg-body px-2 text-body-tertiary text-uppercase small">
        {{ $text }}
    </div>
</div>
