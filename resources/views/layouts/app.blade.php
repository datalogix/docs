{{-- The layout of the component pages (Livewire): the docs frame, titled after the component. --}}
<x-site.docs
    :title="$title ?? \App\Packages\Tallkit\ComponentDocs::meta((string) request()->segment(2))['title'] ?? null"
    :description="\App\Packages\Tallkit\ComponentDocs::meta((string) request()->segment(2))['summary'] ?? null"
>
    {{ $slot }}
</x-site.docs>
