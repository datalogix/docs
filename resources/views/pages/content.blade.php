<?php

use Livewire\Component;

new class extends Component {
    public array $memberList = [
        ['id' => 1, 'name' => 'Ana Souza', 'email' => 'ana@example.com', 'role' => 'Admin'],
        ['id' => 2, 'name' => 'Bruno Lima', 'email' => 'bruno@example.com', 'role' => 'Editor'],
        ['id' => 3, 'name' => 'Carla Mendes', 'email' => 'carla@example.com', 'role' => 'Viewer'],
    ];

    public bool $twoFactor = false;

    public function with(): array
    {
        return ['members' => collect($this->memberList)->map(fn (array $member) => (object) $member)];
    }

    public function enableTwoFactor(): void
    {
        $this->twoFactor = true;
    }
};

?>
<x-showcase.page slug="content">
    <x-showcase.example title="Sizes" description="`size` sets the font size and the spacing, and is passed to the icon, title and texts." preview-class="grid gap-5 max-w-md">
        @foreach (['sm', 'md', 'lg', 'xl'] as $size)
            <tk:content :$size icon="mdi:folder" title="Documents" :description="'Size ' . $size" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Actions"
        preview-class="grid gap-4 max-w-lg"
        php="public bool $twoFactor = false;

public function enableTwoFactor(): void
{
    $this->twoFactor = true;
}"
    >
        <tk:content
            title="Two-factor authentication"
            description="Ask for a code from your phone when signing in."
        >
            <x-slot:actions>
                <tk:button
                    size="sm"
                    wire:click="enableTwoFactor"
                >
                    Enable
                </tk:button>
            </x-slot:actions>
        </tk:content>

        {{-- demo --}}
        <div class="flex items-center gap-3 text-sm text-zinc-500">
            <span>Two-factor: <strong class="text-zinc-900 dark:text-white">{{ $twoFactor ? 'enabled' : 'disabled' }}</strong></span>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="$set('twoFactor', false)">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Prepend and append" description="`prepend` goes above the title and `append` under the description, inside the text column." preview-class="grid gap-4 max-w-md">
        <tk:content icon="mdi:rocket-launch" title="Launch checklist" description="3 of 5 steps done.">
            <x-slot:prepend>
                <tk:badge size="xs" color="green">New</tk:badge>
            </x-slot:prepend>

            <x-slot:append>
                <tk:progress :value="60" class="mt-2" />
            </x-slot:append>
        </tk:content>
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid max-w-lg"
        php="public array $memberList = [
    ['id' => 1, 'name' => 'Ana Souza', 'email' => 'ana@example.com', 'role' => 'Admin'],
    ['id' => 2, 'name' => 'Bruno Lima', 'email' => 'bruno@example.com', 'role' => 'Editor'],
    ['id' => 3, 'name' => 'Carla Mendes', 'email' => 'carla@example.com', 'role' => 'Viewer'],
];

public function with(): array
{
    return ['members' => collect($this->memberList)->map(fn (array $member) => (object) $member)];
}"
    >
        <div class="divide-y divide-zinc-100">
            @foreach ($members as $member)
                <tk:content
                    icon="mdi:user"
                    :title="$member->name"
                    :description="$member->email"
                    class="py-3"
                    wire:key="member-{{ $member->id }}"
                >
                    <x-slot:actions>
                        <tk:badge>{{ $member->role }}</tk:badge>
                    </x-slot:actions>
                </tk:content>
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the row; `title:`, `description:`, `icon:`, `actions:` and `container:` reach the parts. `title:level` makes the title a real heading." preview-class="grid gap-4 max-w-lg">
        <tk:content
            icon="mdi:credit-card"
            icon:class="text-indigo-500"
            title="Billing"
            title:level="2"
            title:badge="Pro"
            description="Plan and invoices."
            description:class="text-xs"
            actions:class="gap-1"
        >
            <x-slot:actions>
                <tk:button size="sm">Change plan</tk:button>
                <tk:button size="sm" variant="ghost" icon="mdi:dots-vertical" tooltip="More" />
            </x-slot:actions>
        </tk:content>
    </x-showcase.example>
</x-showcase.page>
