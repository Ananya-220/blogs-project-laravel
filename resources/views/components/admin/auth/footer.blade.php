@props(['text', 'linkText', 'link'])

<div class="text-center text-body-secondary mt-2">

    {{ $text }}

    <a href="{{ $link }}">
        {{ $linkText }}
    </a>

</div>
