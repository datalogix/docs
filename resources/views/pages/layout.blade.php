<?php

use Livewire\Component;

new class extends Component {
    public array $menu = [
        ['label' => 'Dashboard', 'href' => '/components/layout', 'icon' => 'mdi:view-dashboard'],
        ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => '3'],
        ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
    ];

    public array $userMenu = [
        ['label' => 'Profile', 'href' => '#profile', 'icon' => 'mdi:account'],
        ['label' => 'Sign out', 'href' => '#sign-out', 'icon' => 'mdi:logout'],
    ];

    public array $secondary = [
        ['label' => 'Help', 'href' => '#help', 'icon' => 'mdi:help-circle-outline'],
        ['label' => 'Settings', 'href' => '#settings', 'icon' => 'mdi:cog'],
    ];

    public bool $signedOut = false;

    public string $email = '';

    public ?string $linkSentTo = null;

    public function logout(): void
    {
        $this->signedOut = true;
    }

    public function sendLink(): void
    {
        $this->validate(['email' => 'required|email']);

        $this->linkSentTo = $this->email;
    }
};

?>
<x-showcase.page slug="layout">
    {{-- tk:html cannot render inside this page: the layout alone, in a box that stands in for the browser window. --}}
    <x-showcase.example
        title="Usage"
        preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public bool $signedOut = false;

public function logout(): void
{
    $this->signedOut = true;
}"
    >
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
        {{-- /demo --}}
        <tk:layout.sidebar
            :menu="[
                ['label' => 'Dashboard', 'href' => '/components/layout', 'icon' => 'mdi:view-dashboard'],
                ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart'],
            ]"
            :user-menu="[
                ['label' => 'Profile', 'href' => '#profile'],
                ['label' => 'Sign out', 'action' => 'logout'],
            ]"
            class="min-h-full"
            sidebar:name="usage-demo"
            sidebar-open:name="usage-demo"
            sidebar-close:name="usage-demo"
            main:id="usage-demo-main"
        >
            <tk:heading level="1" size="lg" label="Dashboard" />
            {{-- demo --}}
            <tk:text variant="subtle">{{ $signedOut ? 'Signed out (Sign out called logout).' : 'Open the account menu and pick Sign out.' }}</tk:text>
            {{-- /demo --}}
        </tk:layout.sidebar>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Top navigation"
        preview-class="relative h-72 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public array $menu = [
    ['label' => 'Dashboard', 'href' => '/components/layout', 'icon' => 'mdi:view-dashboard'],
    ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => '3'],
    ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
];

public array $userMenu = [
    ['label' => 'Profile', 'href' => '#profile', 'icon' => 'mdi:account'],
    ['label' => 'Sign out', 'href' => '#sign-out', 'icon' => 'mdi:logout'],
];"
    >
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
        {{-- /demo --}}
        <tk:layout.header
            :menu="$menu"
            :user-menu="$userMenu"
            align="center"
            class="min-h-full"
            sidebar:name="header-demo"
            sidebar-open:name="header-demo"
            sidebar-close:name="header-demo"
            main:id="header-demo-main"
        >
            <tk:heading level="1" size="lg" label="Orders" />
        </tk:layout.header>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Header and sidebar slots"
        preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public array $menu = [
    ['label' => 'Dashboard', 'href' => '/components/layout', 'icon' => 'mdi:view-dashboard'],
    ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => '3'],
    ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
];

public array $secondary = [
    ['label' => 'Help', 'href' => '#help', 'icon' => 'mdi:help-circle-outline'],
    ['label' => 'Settings', 'href' => '#settings', 'icon' => 'mdi:cog'],
];"
    >
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
        {{-- /demo --}}
        <tk:layout.sidebar
            :menu="$menu"
            class="min-h-full"
            sidebar:name="slots-demo"
            sidebar-open:name="slots-demo"
            sidebar-close:name="slots-demo"
            main:id="slots-demo-main"
        >
            <x-slot:brand>
                <tk:brand
                    logo="/imgs/logo.png"
                    name="Acme"
                />
            </x-slot:brand>

            <x-slot:search>
                <tk:command.modal shortcut="alt.k" />
            </x-slot:search>

            <x-slot:sidebar>
                <tk:nav
                    :items="$secondary"
                    list
                    class="mt-auto"
                />
            </x-slot:sidebar>

            <tk:heading level="1" size="lg" label="Dashboard" />
        </tk:layout.sidebar>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Error pages"
        preview-class="relative h-[28rem] overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        <tk:layout.error class="h-full min-h-full">
            <tk:heading
                level="1"
                label="Page not found"
            />
            <tk:button
                href="/"
                label="Back home"
            />
        </tk:layout.error>
    </x-showcase.example>

    <x-showcase.example
        title="Hero beside the form"
        description="The `hero` slot fills the other half of a `tk:layout.auth` page on large screens, in place of the images found in `public/`."
        preview-class="relative h-[28rem] overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public string $email = '';

public ?string $linkSentTo = null;

public function sendLink(): void
{
    $this->validate(['email' => 'required|email']);

    $this->linkSentTo = $this->email;
}"
    >
        <tk:layout.auth class="min-h-full h-full" brand:name="Acme">
            <x-slot:hero>
                <div class="flex h-full flex-col justify-end bg-indigo-600 p-8">
                    <tk:text size="xl" weight class="text-white" label="Run your store from anywhere." />
                </div>
            </x-slot:hero>

            <tk:form wire:submit="sendLink" class="grid gap-4" submit:label="Send sign-in link">
                <tk:input wire:model="email" type="email" label="Email" />

                @if ($linkSentTo)
                    <tk:text size="sm" color="green" icon="mdi:check">Link sent to {{ $linkSentTo }}</tk:text>
                @endif
            </tk:form>
        </tk:layout.auth>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Each piece takes attributes through its prefix: `sidebar:`, `header:`, `main:`, `appearance:` and more. Here a wider sidebar, a white header and the toggle instead of the menu."
        preview-class="relative h-80 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        <div class="relative h-full overflow-y-auto">
            <tk:layout.sidebar
                :$menu
                appearance="toggle"
                class="min-h-full"
                sidebar:class="w-72"
                header:variant="subtle"
                main:class="pb-16"
                sidebar:name="custom-demo"
                sidebar-open:name="custom-demo"
                sidebar-close:name="custom-demo"
                main:id="custom-demo-main"
            >
                <tk:heading level="1" size="lg" label="Customers" />
            </tk:layout.sidebar>
        </div>
    </x-showcase.example>
</x-showcase.page>
