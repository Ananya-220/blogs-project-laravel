@props(['id', 'title', 'size' => ''])

<div class="modal fade" id="{{ $id }}" data-coreui-backdrop="static" data-coreui-keyboard="false" tabindex="-1"
    aria-labelledby="{{ $id }}Label" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered {{ $size }}">
        <div class="modal-content" id="{{ $id }}Content">

            {{ $slot }}

        </div>
    </div>

</div>
