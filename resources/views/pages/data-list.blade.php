<?php

use Livewire\Component;

new class extends Component {
    public array $patientData = [
        'name' => 'Ana Souza',
        'tax_id' => '123.456.789-00',
        'phone' => null,
        'city' => 'Campinas',
        'contacts' => [],
    ];

    public array $projectData = [
        'contract_number' => '2024/0815',
        'amount_formatted' => 'R$ 120.000,00',
        'balance_formatted' => 'R$ 34.500,00',
        'owner' => ['name' => 'Bruno Reis'],
    ];

    public array $userData = [
        'email' => 'ana@example.com',
        'roles' => [['name' => 'Admin'], ['name' => 'Editor']],
    ];

    public function with(): array
    {
        return [
            'patient' => (object) [...$this->patientData, 'contacts' => collect($this->patientData['contacts'])],
            'project' => (object) [...$this->projectData, 'owner' => (object) $this->projectData['owner']],
            'user' => (object) [
                ...$this->userData,
                'roles' => collect($this->userData['roles'])->map(fn (array $role) => (object) $role),
                'last_login_at' => now()->subHours(3),
            ],
        ];
    }

    public function move(): void
    {
        $this->patientData['city'] = $this->patientData['city'] === 'Campinas' ? 'Santos' : 'Campinas';
    }
};

?>
<x-showcase.page slug="data-list">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4"
        php="public array $patientData = [
    'name' => 'Ana Souza',
    'tax_id' => '123.456.789-00',
    'phone' => null,
    'city' => 'Campinas',
];

public function with(): array
{
    return ['patient' => (object) $this->patientData];
}

public function move(): void
{
    $this->patientData['city'] = $this->patientData['city'] === 'Campinas' ? 'Santos' : 'Campinas';
}"
    >
        <tk:data-list
            columns="2"
            :items="[
                'Name' => $patient->name,
                'Tax id' => $patient->tax_id,
                'Phone' => $patient->phone,
                'City' => $patient->city,
            ]"
        />

        {{-- demo --}}
        <div>
            <tk:button size="sm" wire:click="move">Change city</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="In rows"
        preview-class="grid gap-4 max-w-sm"
        php="public array $projectData = [
    'contract_number' => '2024/0815',
    'amount_formatted' => 'R$ 120.000,00',
    'balance_formatted' => 'R$ 34.500,00',
];

public function with(): array
{
    return ['project' => (object) $this->projectData];
}"
    >
        <tk:card>
            <tk:data-list
                inline
                divided
                size="sm"
                :items="[
                    'Contract' => $project->contract_number,
                    'Amount' => $project->amount_formatted,
                    'Balance' => $project->balance_formatted,
                ]"
            />
        </tk:card>
    </x-showcase.example>

    <x-showcase.example
        title="Values with markup"
        preview-class="grid gap-4 max-w-sm"
        php="public array $projectData = [
    'owner' => ['name' => 'Bruno Reis'],
];

public function with(): array
{
    return ['project' => (object) ['owner' => (object) $this->projectData['owner']]];
}"
    >
        <tk:data-list inline>
            <tk:data-list.item label="Status">
                <tk:badge color="green">Up to date</tk:badge>
            </tk:data-list.item>

            <tk:data-list.item
                label="Owner"
                icon="mdi:account"
                :value="$project->owner->name"
            />
        </tk:data-list>
    </x-showcase.example>

    <x-showcase.example
        title="From data, with options per pair"
        preview-class="grid gap-4"
        php="public array $userData = [
    'email' => 'ana@example.com',
    'roles' => [['name' => 'Admin'], ['name' => 'Editor']],
];

public function with(): array
{
    return ['user' => (object) [
        ...$this->userData,
        'roles' => collect($this->userData['roles'])->map(fn (array $role) => (object) $role),
        'last_login_at' => now()->subHours(3),
    ]];
}"
    >
        <tk:data-list
            :items="[
                'Email' => ['value' => $user->email, 'icon' => 'mdi:email-outline'],
                'Roles' => $user->roles->pluck('name')->all(),
                'Last login' => $user->last_login_at?->diffForHumans(),
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="When there is nothing to show"
        preview-class="grid gap-4"
        php="public array $patientData = [
    'contacts' => [],
];

public function with(): array
{
    return ['patient' => (object) ['contacts' => collect($this->patientData['contacts'])]];
}"
    >
        <tk:data-list
            :items="$patient->contacts->pluck('value', 'type')"
            empty="No contacts yet"
        />
    </x-showcase.example>

    <x-showcase.example title="Hiding empty values" description="`:placeholder=&quot;false&quot;` leaves out the pairs whose value is empty instead of showing &quot;—&quot;." preview-class="grid gap-4">
        <tk:data-list :placeholder="false" :items="['Name' => 'Ana Souza', 'Phone' => null, 'City' => 'Campinas']" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`label:` and `value:` reach each label and value; `item:` each pair from `items`." preview-class="grid gap-4 max-w-sm">
        <tk:data-list inline :items="['Subtotal' => 'R$ 100,00', 'Shipping' => 'R$ 15,00', 'Total' => 'R$ 115,00']" label:class="font-medium" value:class="tabular-nums" />
    </x-showcase.example>
</x-showcase.page>
