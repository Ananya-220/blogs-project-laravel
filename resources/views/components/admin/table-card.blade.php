@props(['title'])

<div class="card shadow mt-5 mb-4">

    <div class="card-header py-3">

        <h5 class="m-0 font-weight-bold text-primary">
            {{ $title }}
        </h5>

        @isset($actions)
            {{ $actions }}
        @endisset
    </div>

    <div class="card-body">
        {{ $slot }}
    </div>

</div>
