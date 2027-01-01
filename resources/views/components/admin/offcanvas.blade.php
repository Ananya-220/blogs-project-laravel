@props(['id', 'title', 'placement' => 'end'])

<div {{ $attributes->merge(['class' => "offcanvas offcanvas-$placement"]) }} tabindex="-1" id="{{ $id }}"
    style="width:1000px" aria-labelledby="{{ $id }}Label">

    <div class="offcanvas-header">

        <h5 class="offcanvas-title" id="{{ $id }}Label">
            {{ $title }}
        </h5>

        <button type="button" class="btn-close" data-coreui-dismiss="offcanvas" aria-label="Close">
        </button>

    </div>

    <div class="offcanvas-body px-4">

        {{ $slot }}

    </div>

</div>
