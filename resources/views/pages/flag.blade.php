<?php

use Livewire\Component;

new class extends Component {
    //
};

?>
<x-showcase.page slug="flag">

    <x-showcase.example title="Countries" description="`country` takes any two-letter country code." preview-class="flex flex-wrap items-center gap-3">
        @foreach (['br', 'pt', 'us', 'jp', 'de', 'ar'] as $country)
            <tk:flag :$country />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the height, from `xs` to `3xl`; the width follows the shape." preview-class="flex flex-wrap items-center gap-3">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <tk:flag country="br" :$size />
        @endforeach
        @foreach (['md', 'xl', '3xl'] as $size)
            <tk:flag country="br" circle :$size />
        @endforeach
    </x-showcase.example>
</x-showcase.page>
