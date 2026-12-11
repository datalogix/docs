{{-- A component without a page of its own: its doc's examples (live when they can be) and reference, in the docs frame like a page (layouts/app). --}}
<x-site.docs
    :title="\App\Packages\Tallkit\ComponentDocs::meta($slug)['title'] ?? null"
    :description="\App\Packages\Tallkit\ComponentDocs::meta($slug)['summary'] ?? null"
>
    <x-showcase.page :$slug />
</x-site.docs>
