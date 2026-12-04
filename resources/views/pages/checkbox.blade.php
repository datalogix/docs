<?php

use Livewire\Component;

new class extends Component {
    public bool $terms = false;

    public array $selectedRoles = ['editor'];

    public array $tags = [];

    public array $notifications = ['email'];

    public function with(): array
    {
        return ['roles' => collect([
            ['id' => 1, 'slug' => 'admin', 'name' => 'Admin'],
            ['id' => 2, 'slug' => 'editor', 'name' => 'Editor'],
            ['id' => 3, 'slug' => 'viewer', 'name' => 'Viewer'],
        ])->map(fn (array $role) => (object) $role)];
    }
};

?>
<x-showcase.page slug="checkbox">
    <x-showcase.example title="Label as markup" description="The slot can hold the label as markup, in place of `label`." preview-class="grid gap-3">
        <tk:checkbox name="marketing">Send me <strong>product updates</strong></tk:checkbox>
    </x-showcase.example>

    <x-showcase.example title="Description and help" description="The field props `description` and `help` add text around the box; `checked` checks it on the first render." preview-class="grid gap-4 max-w-md">
        <tk:checkbox
            name="weekly_report"
            label="Weekly report"
            description="A summary of orders and revenue, every Monday."
            help="Sent to the account owner only."
            checked
        />
    </x-showcase.example>

    <x-showcase.example title="Colors and sizes" description="`color` fills the checked box (`accent` or a palette color) and `size` sets the size of the box and the label." preview-class="grid gap-3">
        <div class="flex flex-wrap items-center gap-6">
            @foreach (['accent', 'blue', 'green', 'amber', 'red', 'violet'] as $color)
                <tk:checkbox :$color :label="ucfirst($color)" checked />
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-6">
            @foreach (['sm', 'md', 'lg', 'xl'] as $size)
                <tk:checkbox :$size :label="strtoupper($size)" checked />
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example title="States and icons" description="`disabled` blocks the box and `indeterminate` starts it partially checked. `icon-on`, `icon-off` and `icon-indeterminate` change the icons." preview-class="grid gap-3">
        <tk:checkbox label="Disabled" disabled />
        <tk:checkbox label="Disabled and checked" disabled checked />
        <tk:checkbox label="Partially checked" indeterminate />
        <tk:checkbox label="Favorite" icon-on="mdi:heart" color="red" checked />
        <tk:checkbox label="Not available" icon-off="mdi:close" />
    </x-showcase.example>

    <x-showcase.example title="Alignment" description="`align` places the box before the label (`left`), right after it (`right`) or at the ends of the row (`justify-left`, `justify-right`)." preview-class="grid gap-3 max-w-sm">
        @foreach (['left', 'right', 'justify-left', 'justify-right'] as $align)
            <tk:checkbox :$align :label="'Align '.$align" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-3"
        php="public bool $terms = false;"
    >
        <tk:checkbox
            wire:model="terms"
            label="I accept the terms"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$terms: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.terms)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Several values in one property"
        preview-class="grid gap-3"
        php="public array $selectedRoles = ['editor'];

public function with(): array
{
    return ['roles' => collect([
        ['id' => 1, 'slug' => 'admin', 'name' => 'Admin'],
        ['id' => 2, 'slug' => 'editor', 'name' => 'Editor'],
        ['id' => 3, 'slug' => 'viewer', 'name' => 'Viewer'],
    ])->map(fn (array $role) => (object) $role)];
}"
    >
        @foreach ($roles as $role)
            <tk:checkbox
                wire:model="selectedRoles"
                :value="$role->slug"
                :label="$role->name"
                wire:key="role-{{ $role->id }}"
            />
        @endforeach

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$selectedRoles: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.selectedRoles)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A group from options"
        preview-class="grid gap-4 max-w-md"
        php="public array $tags = [];"
    >
        <tk:checkbox.group
            wire:model="tags"
            label="Tags"
            description="Pick any that apply"
            :options="['news' => 'News', 'sports' => 'Sports', 'tech' => 'Tech']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$tags: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.tags)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Group headings and box props"
        description="In a `tk:checkbox.group`, keyed nested arrays add headings, `value` checks options on the first render and `checkbox:` attributes reach every box."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:checkbox.group
            name="ingredients"
            label="Ingredients"
            :value="['tomato']"
            :options="['Vegetables' => ['tomato' => 'Tomato', 'onion' => 'Onion'], 'Cheese' => ['mozzarella' => 'Mozzarella', 'parmesan' => 'Parmesan']]"
            checkbox:color="blue"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Select all by group"
        description="With the same `group` on `tk:checkbox.all` and on a `tk:checkbox.group`, it controls the boxes of that group anywhere on the page."
        preview-class="grid gap-3 max-w-md"
        php="public array $notifications = ['email'];"
    >
        <tk:checkbox.group
            wire:model.live="notifications"
            group="notifications"
            label="Notification channels"
            :options="['email' => 'Email', 'sms' => 'SMS', 'push' => 'Push']"
        >
            <tk:checkbox.all group="notifications" label="All channels" />
        </tk:checkbox.group>
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Channels: <strong class="text-zinc-900 dark:text-white">{{ implode(', ', $notifications) ?: '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<input>`; prefixed attributes reach the box wrapper (`control:`) and the icons (`icon-on:`)." preview-class="grid gap-3">
        <tk:checkbox name="starred" label="Starred" checked class="rounded-full" control:class="size-6" icon-on="mdi:star" icon-on:class="text-amber-300" />
    </x-showcase.example>
</x-showcase.page>
