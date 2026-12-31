<x-frontend.layout title="Home - Omnivibe">

    <x-frontend.navbar />

    <x-frontend.top-section />

    <x-frontend.featured :featuredPost="$featuredPost" />

    <x-frontend.posts :posts="$posts" />

    <x-frontend.footer />

</x-frontend.layout>
