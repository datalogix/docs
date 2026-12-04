<?php

use Livewire\Component;

new class extends Component {
    public function with(): array
    {
        return [
            'order' => (object) [
                'created_at' => now()->subDays(2),
                'paid_at' => now()->subDay(),
            ],
            'activities' => collect([
                ['id' => 1, 'description' => 'Created the project', 'created_at' => now()->subDays(3), 'icon' => 'mdi:folder-plus-outline', 'causer' => (object) ['name' => 'Ana Souza']],
                ['id' => 2, 'description' => 'Invited Bruno Reis', 'created_at' => now()->subDay(), 'icon' => 'mdi:account-plus-outline', 'causer' => (object) ['name' => 'Ana Souza']],
                ['id' => 3, 'description' => 'Archived old tasks', 'created_at' => now()->subHours(2), 'icon' => 'mdi:archive-outline', 'causer' => null],
            ])->map(fn (array $activity) => (object) $activity),
        ];
    }
};

?>
<x-showcase.page slug="timeline">
    <x-showcase.example
        title="Usage"
        php="public function with(): array
{
    return [
        'order' => (object) [
            'created_at' => now()->subDays(2),
            'paid_at' => now()->subDay(),
        ],
    ];
}"
        preview-class="grid gap-4"
    >
        <tk:timeline
            :items="[
                ['title' => 'Order placed', 'time' => $order->created_at, 'icon' => 'mdi:check', 'color' => 'green'],
                ['title' => 'Payment approved', 'description' => 'Pix', 'time' => $order->paid_at],
                ['title' => 'Shipped', 'color' => 'blue'],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="From a collection"
        php="public function with(): array
{
    return [
        'activities' => collect([
            ['id' => 1, 'description' => 'Created the project', 'created_at' => now()->subDays(3), 'icon' => 'mdi:folder-plus-outline', 'causer' => (object) ['name' => 'Ana Souza']],
            // ...
        ])->map(fn (array $activity) => (object) $activity),
    ];
}"
        preview-class="grid gap-4"
    >
        <tk:timeline>
            @foreach ($activities as $activity)
                <tk:timeline.item
                    :title="$activity->description"
                    :time="$activity->created_at"
                    :icon="$activity->icon"
                    wire:key="activity-{{ $activity->id }}"
                >
                    <tk:text size="sm">{{ $activity->causer?->name }}</tk:text>
                </tk:timeline.item>
            @endforeach
        </tk:timeline>
    </x-showcase.example>

    <x-showcase.example title="Icon slot" description="An `icon` slot takes any content in place of the icon in the marker." preview-class="grid gap-4">
        <tk:timeline>
            <tk:timeline.item title="Comment added" :time="now()->subHours(3)" icon="mdi:comment-outline">
                <tk:text size="sm" variant="subtle">"Looks good, approved."</tk:text>
            </tk:timeline.item>
            <tk:timeline.item title="Milestone reached" :time="now()->subHour()">
                <x-slot:icon><span>🎉</span></x-slot:icon>
            </tk:timeline.item>
        </tk:timeline>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the text, the markers and the spacing." preview-class="grid gap-8 sm:grid-cols-2">
        @foreach (['sm', 'lg'] as $size)
            <tk:timeline :$size :items="[['title' => 'Created', 'icon' => 'mdi:plus'], ['title' => 'Updated']]" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`item:` reaches each item from `items`, and inside an item `marker:`, `title:`, `time:` and `description:` each part." preview-class="grid gap-4">
        <tk:timeline :items="[['title' => 'Deployed', 'time' => now()->subMinutes(5)], ['title' => 'Built']]" item:title:class="uppercase tracking-wide" item:marker:class="ring-4 ring-sky-100 dark:ring-sky-900" />
    </x-showcase.example>
</x-showcase.page>
