<?php

use Livewire\Component;

new class extends Component {
    public function with(): array
    {
        return [
            'activity' => [
                ['id' => 'order-shipped', 'title' => 'Order shipped', 'message' => 'Order #1042 is on the way.', 'type' => 'success', 'url' => '#inline-from-your-own-data', 'created_at' => now()->subMinutes(5)],
                ['id' => 'payment-failed', 'title' => 'Payment failed', 'message' => 'The card of Grace Hopper was declined.', 'type' => 'error', 'created_at' => now()->subHours(3)],
                ['id' => 'password-changed', 'title' => 'Password changed', 'message' => 'Your password was changed from a new device.', 'type' => 'warning', 'created_at' => now()->subDay()],
                ['id' => 'new-customer', 'title' => 'New customer', 'message' => 'Alan Turing created an account.', 'type' => 'info', 'created_at' => now()->subDays(3), 'read_at' => now()->subDays(2)],
                ['id' => 'invoice-paid', 'title' => 'Invoice paid', 'message' => 'Invoice #318 was paid.', 'type' => 'success', 'created_at' => now()->subDays(12), 'read_at' => now()->subDays(10)],
            ],
        ];
    }
};

?>
<x-showcase.page slug="notification">
    <x-showcase.example
        title="Inline, from your own data"
        preview-class="grid gap-4 max-w-sm"
        php="public function with(): array
{
    return [
        'activity' => [
            ['id' => 'order-shipped', 'title' => 'Order shipped', 'message' => 'Order #1042 is on the way.', 'type' => 'success', 'url' => '/orders/1042', 'created_at' => now()->subMinutes(5)],
            ['id' => 'payment-failed', 'title' => 'Payment failed', 'message' => 'The card of Grace Hopper was declined.', 'type' => 'error', 'created_at' => now()->subHours(3)],
            // ...
            ['id' => 'invoice-paid', 'title' => 'Invoice paid', 'message' => 'Invoice #318 was paid.', 'type' => 'success', 'created_at' => now()->subDays(12), 'read_at' => now()->subDays(10)],
        ],
    ];
}"
    >
        <tk:notification
            variant="inline"
            :tabs="false"
            compact
            :items="$activity"
        />
    </x-showcase.example>

    <x-showcase.example title="Bell with your own data" description="`items` works with the bell too: here it lists the same activity, grouped by day.">
        <tk:notification :items="$activity" grouped />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the bell and the panel, from `xs` to `3xl`.">
        @foreach (['sm', 'md', 'lg', 'xl'] as $size)
            <tk:notification :items="$activity" :$size />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Empty" description="With no unread notifications the bell has no dot and the Unread tab shows its empty message, changed here with `list-unread:empty`." preview-class="grid gap-4 max-w-md">
        <tk:notification :items="[]" variant="inline" list-unread:empty="All caught up!" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Prefixed attributes reach the parts: `trigger:` the bell, `popover:` the panel, `tab-unread:` and `tab-read:` the tabs, `list-unread:item:` each notification.">
        <tk:notification
            :items="$activity"
            trigger:variant="ghost"
            popover:class="max-w-md"
            tab-unread:label="New"
            tab-read:label="Seen"
            list-unread:item:time:class="text-xs text-blue-500"
        />
    </x-showcase.example>
</x-showcase.page>
