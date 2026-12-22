@props(['title'])

<div class="card p-4">
    <div class="card-body d-flex flex-column gap-4">

        <x-admin.auth.logo />

        <h2 class="h5 text-center">{{ $title }}</h2>

        {{ $slot }}

    </div>
</div>
