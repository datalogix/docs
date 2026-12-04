<?php

use Livewire\Component;

new class extends Component {
    public array $menu = [
        ['label' => 'Profile', 'href' => '/components/page', 'icon' => 'mdi:account'],
        ['label' => 'Password', 'href' => '#password', 'icon' => 'mdi:lock'],
        ['label' => 'Notifications', 'href' => '#notifications', 'icon' => 'mdi:bell'],
    ];

    public string $name = 'Ana Souza';

    public ?string $savedAt = null;

    public function save(): void
    {
        $this->savedAt = now()->format('H:i:s');
    }
};

?>
<x-showcase.page slug="page">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4"
        php="public string $name = 'Ana Souza';

public ?string $savedAt = null;

public function save(): void
{
    $this->savedAt = now()->format('H:i:s');
}"
    >
        <tk:page
            title="Settings"
            subtitle="Manage your account."
            :menu="[
                ['label' => 'Profile', 'href' => '/components/page'],
                ['label' => 'Password', 'href' => '#password'],
                ['label' => 'Notifications', 'href' => '#notifications'],
            ]"
        >
            <tk:form wire:submit="save">
                <tk:input wire:model="name" label="Name" />

                {{-- demo --}}
                @if ($savedAt)
                    <tk:text size="sm" color="green" icon="mdi:check">Saved at {{ $savedAt }}</tk:text>
                @endif
                {{-- /demo --}}
            </tk:form>
        </tk:page>
    </x-showcase.example>

    <x-showcase.example
        title="Actions and breakpoint"
        description="The `actions` slot sits at the end of the title row. `breakpoint` sets from which width the menu is a side column; with `2xl` it stays a select at this width."
        preview-class="grid gap-4"
    >
        <tk:page title="Billing" subtitle="Plan, invoices and payment method." title:level="2" breakpoint="2xl" :$menu>
            <x-slot:actions>
                <tk:button size="sm" icon="mdi:download" label="Export" />
            </x-slot:actions>

            <tk:text label="You are on the Business plan, renewed every month." />
        </tk:page>
    </x-showcase.example>

    {{-- tk:html cannot render inside this page: the error layout alone, in a box that stands in for the browser window. --}}
    <x-showcase.example
        title="An error page"
        preview-class="relative h-[28rem] overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        <tk:layout.error class="h-full min-h-full">
            <tk:page.error code="404" />
        </tk:layout.error>
    </x-showcase.example>

    <x-showcase.example title="Error codes" description="The texts change with the code (400, 401, 403, 419, 429, 500, 502, 503, 504) and are translated. `:home-url=false` removes the button; `size` sets the text size." preview-class="grid gap-4">
        @foreach ([403, 500, 503] as $code)
            <div class="flex h-56 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 px-4 dark:border-white/10" wire:key="error-{{ $code }}">
                <tk:page.error :$code size="sm" :home-url="false" />
            </div>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Custom texts and content" description="`title` and `description` replace the default texts, and the slot adds content between the texts and the home button." :center="true">
        <tk:page.error code="402" title="Your trial has ended" description="Choose a plan to keep using Acme." home-url="#example-custom-texts-and-content">
            <tk:button variant="primary" icon="mdi:credit-card" label="See plans" />
        </tk:page.error>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes on `tk:page` go to its section; `menu:`, `nav:`, `select:` and `area:` reach the menu column, the nav, the select and the content area." preview-class="grid gap-4">
        <tk:page title="Team" title:level="2" :$menu menu:class="w-48" area:class="rounded-lg border border-zinc-200 p-4 dark:border-white/10">
            <tk:text label="3 members in this workspace." />
        </tk:page>
    </x-showcase.example>
</x-showcase.page>
