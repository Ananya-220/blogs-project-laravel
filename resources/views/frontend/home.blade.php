<x-frontend.layout title="Home - Omnivibe">

    <x-frontend.top-section />

    <x-frontend.featured :featuredPost="$featuredPost" />

    <x-frontend.post-grid :posts="$posts" title="Latest Stories" subtitle="Explore our latest articles and insights." />

</x-frontend.layout>
