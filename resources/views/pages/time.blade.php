<?php

use Illuminate\Support\Carbon;
use Livewire\Component;

new class extends Component {
    public ?string $lastLoginAt = null;

    public function with(): array
    {
        return [
            'comment' => (object) ['created_at' => now()->subMinutes(5)],
            'user' => (object) ['last_login_at' => $this->lastLoginAt ? Carbon::parse($this->lastLoginAt) : null],
            'order' => (object) ['shipped_at' => now()->subWeek()],
        ];
    }

    public function login(): void
    {
        $this->lastLoginAt = now()->toIso8601String();
    }
};

?>
<x-showcase.page slug="time">
    <x-showcase.example
        title="Usage"
        php="public function with(): array
{
    return ['comment' => (object) ['created_at' => now()->subMinutes(5)]];
}"
    >
        <tk:time :value="$comment->created_at" />
    </x-showcase.example>

    <x-showcase.example
        title="A fallback for empty dates"
        php="public ?string $lastLoginAt = null;

public function with(): array
{
    return ['user' => (object) ['last_login_at' => $this->lastLoginAt ? Carbon::parse($this->lastLoginAt) : null]];
}"
    >
        <tk:time
            :value="$user->last_login_at"
            fallback="Never"
        />

        {{-- demo --}}
        <tk:button size="sm" icon="mdi:login" wire:click="login">Log in now</tk:button>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Your own text"
        php="public function with(): array
{
    return ['order' => (object) ['shipped_at' => now()->subWeek()]];
}"
    >
        <tk:time
            :value="$order->shipped_at"
            format="LL"
        >
            {{ $order->shipped_at->isoFormat('LL') }}
        </tk:time>
    </x-showcase.example>

    <x-showcase.example title="Past and future" description="Past dates read as &quot;... ago&quot; and future dates as &quot;... from now&quot;.">
        <tk:time :value="now()->subDays(3)" />
        <tk:time :value="now()->addDays(2)" />
    </x-showcase.example>

    <x-showcase.example title="Tooltip format" description="`format` is the ISO format of the tooltip, `LLL` by default.">
        <tk:time :value="now()->subMonth()" format="LL" />
        <tk:time :value="now()->subHours(2)" format="dddd, LT" />
    </x-showcase.example>
</x-showcase.page>
