<?php

use Livewire\Component;

new class extends Component {
    public array $userList = [];

    public function mount(): void
    {
        $this->resetUsers();
    }

    public function with(): array
    {
        return [
            'project' => (object) ['members' => ['Ana Lima', 'Bruno Reis', 'Caio Sá', 'Davi Luz', 'Eva Rocha', 'Fábio Melo', 'Gabi Nunes']],
            'users' => collect($this->userList)->map(fn (array $user) => (object) $user),
        ];
    }

    public function remove(int $id): void
    {
        $this->userList = array_values(array_filter($this->userList, fn (array $user) => $user['id'] !== $id));
    }

    public function resetUsers(): void
    {
        $this->userList = [
            ['id' => 1, 'name' => 'Ada Lovelace', 'email' => 'ada@example.com'],
            ['id' => 2, 'name' => 'Grace Hopper', 'email' => 'grace@example.com'],
            ['id' => 3, 'name' => 'Alan Turing', 'email' => 'alan@example.com'],
        ];
    }
};

?>
<x-showcase.page slug="avatar">

    <x-showcase.example
        title="Group"
        php="public function with(): array
{
    return ['project' => (object) ['members' => ['Ana Lima', 'Bruno Reis', 'Caio Sá', 'Davi Luz', 'Eva Rocha', 'Fábio Melo', 'Gabi Nunes']]];
}"
    >
        <tk:avatar.group
            :items="$project->members"
            max="4"
            size="sm"
            aria-label="Members"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Profile"
        preview-class="grid gap-4 max-w-md"
        php="public array $userList = [
    ['id' => 1, 'name' => 'Ada Lovelace', 'email' => 'ada@example.com'],
    // ...
];

public function with(): array
{
    return ['users' => collect($this->userList)->map(fn (array $user) => (object) $user)];
}

public function remove(int $id): void
{
    $this->userList = array_values(array_filter($this->userList, fn (array $user) => $user['id'] !== $id));
}"
    >
        <ul>
            @foreach ($users as $user)
                <li wire:key="user-{{ $user->id }}">
                    <tk:avatar.profile :user="$user">
                        <x-slot:actions>
                            <tk:button
                                size="sm"
                                wire:click="remove({{ $user->id }})"
                            >
                                Remove
                            </tk:button>
                        </x-slot:actions>
                    </tk:avatar.profile>
                </li>
            @endforeach
        </ul>

        {{-- demo --}}
        <div>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetUsers">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Account menu" preview-class="flex flex-wrap items-start gap-8 min-h-64">
        <tk:avatar.menu
            :items="[
                ['label' => 'Profile', 'href' => '#account-menu'],
                ['label' => 'Sign out', 'href' => '#account-menu'],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example title="Default icon" description="`icon` with no name shows a generic user icon.">
        <tk:avatar icon :user="false" />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` goes from `xs` to `3xl`; `square` gives a rounded square.">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <tk:avatar :$size name="Maria Silva" />
        @endforeach
        <tk:avatar size="xl" square name="Maria Silva" />
    </x-showcase.example>

    <x-showcase.example title="Colors" description="`auto` picks a stable color from the name; a color name uses its pastel; `accent`, `inverse`, `filled`, `outline`, `ghost` and `subtle` are neutral variants.">
        @foreach (['auto', 'red', 'blue', 'emerald', 'amber', 'accent', 'inverse', 'filled', 'outline', 'ghost', 'subtle'] as $color)
            <tk:avatar :$color :name="ucfirst($color).' Color'" tooltip />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Auto colors" description="With `color='auto'` each name always gets the same background.">
        @foreach (['Ana Lima', 'Bruno Reis', 'Caio Sá', 'Davi Luz', 'Eva Rocha', 'Fábio Melo'] as $name)
            <tk:avatar :$name color="auto" tooltip />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Tooltip and link" description="`tooltip` (`true` shows the name) and `href` make the avatar a link.">
        <tk:avatar name="Ada Lovelace" tooltip />
        <tk:avatar name="Grace Hopper" tooltip="Grace (admin)" color="auto" />
        <tk:avatar name="Alan Turing" href="#tooltip-and-link" color="auto" />
    </x-showcase.example>

    <x-showcase.example title="Group sizes and items" description="`size` and `square` on the group apply to every avatar; an item can be an array of avatar props." preview-class="flex flex-wrap items-center gap-8">
        <tk:avatar.group size="lg" :items="['Ana Lima', 'Bruno Reis', 'Caio Sá']" />
        <tk:avatar.group size="lg" square :items="[['name' => 'Ana Lima', 'color' => 'auto'], ['name' => 'Bruno Reis', 'color' => 'auto'], ['name' => 'Caio Sá', 'color' => 'auto']]" />
    </x-showcase.example>

    <x-showcase.example title="Profile slots" description="`description` replaces the email under the name; `prepend`, `append` and `actions` add content around the profile." preview-class="grid gap-6 max-w-md">
        <tk:avatar.profile size="lg" name="Maria Silva" description="Admin" color="auto">
            <x-slot:prepend><span class="text-xs text-zinc-500">Owner</span></x-slot:prepend>
            <x-slot:append><span class="text-xs text-zinc-500">Member since 2020</span></x-slot:append>
            <x-slot:actions><tk:button size="sm">Edit</tk:button></x-slot:actions>
        </tk:avatar.profile>
    </x-showcase.example>

    <x-showcase.example title="Profile button" description="With `profile`, the menu button shows the profile row and the menu has only the items. `name` and `email` replace the signed-in user." preview-class="flex flex-wrap items-start gap-8 min-h-64">
        <tk:avatar.menu
            profile
            name="Maria Silva"
            email="maria@example.com"
            :items="[
                ['label' => 'Settings', 'href' => '#profile-button'],
                ['label' => 'Sign out', 'href' => '#profile-button'],
            ]"
        />
    </x-showcase.example>
</x-showcase.page>
