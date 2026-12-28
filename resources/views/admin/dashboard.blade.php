<x-admin.layout title="Admin - Dashboard">

    <h1 class="mt-1">Dashboard</h1>

    <div class="row g-4 mt-2">

        <div class="col-md-4">
            <x-admin.card title="Total Categories" :subtitle="$categoriesCount" icon="fa-solid fa-folder-open" color="primary" />
        </div>

        <div class="col-md-4">
            <x-admin.card title="Total Posts" :subtitle="$postsCount" icon="fa-solid fa-newspaper" color="primary" />
        </div>

        <div class="col-md-4">
            <x-admin.card title="Total Users" :subtitle="$usersCount" icon="fa-solid fa-users" color="primary" />
        </div>

    </div>

</x-admin.layout>
