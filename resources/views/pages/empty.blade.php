<?php

use Livewire\Component;

new class extends Component {
    public array $patientList = [];

    public function mount(): void
    {
        $this->resetPatients();
    }

    public function with(): array
    {
        return ['patients' => collect($this->patientList)->map(fn (array $patient) => (object) $patient)];
    }

    public function clearPatients(): void
    {
        $this->patientList = [];
    }

    public function resetPatients(): void
    {
        $this->patientList = [
            ['id' => 1, 'name' => 'Ana Souza'],
            ['id' => 2, 'name' => 'Bruno Reis'],
        ];
    }
};

?>
<x-showcase.page slug="empty">
    <x-showcase.example title="With a description and actions" preview-class="grid gap-4">
        <tk:empty
            border="dashed"
            icon="mdi:account-search-outline"
            title="No patients found"
            description="Change the filters or add a new patient."
        >
            <x-slot:actions>
                <tk:button
                    variant="primary"
                    icon="mdi:plus"
                    href="#with-a-description-and-actions"
                >
                    New patient
                </tk:button>
            </x-slot:actions>
        </tk:empty>
    </x-showcase.example>

    <x-showcase.example
        title="In place of a list"
        preview-class="grid gap-4"
        php="public array $patientList = [
    ['id' => 1, 'name' => 'Ana Souza'],
    ['id' => 2, 'name' => 'Bruno Reis'],
];

public function with(): array
{
    return ['patients' => collect($this->patientList)->map(fn (array $patient) => (object) $patient)];
}"
    >
        @forelse ($patients as $patient)
            <tk:card
                :title="$patient->name"
                wire:key="patient-{{ $patient->id }}"
            />
        @empty
            <tk:empty title="No patients yet" />
        @endforelse

        {{-- demo --}}
        <div class="flex gap-2">
            <tk:button size="sm" wire:click="clearPatients">Clear</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetPatients">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Border and size" description="`border` takes `dashed`, `dotted` or `solid` (none by default); `size` sets the icon, text and padding." preview-class="grid gap-4 sm:grid-cols-3">
        <tk:empty size="sm" border="dotted" title="Dotted" />
        <tk:empty size="sm" border="solid" title="Solid" />
        <tk:empty size="sm" border="dashed" title="Dashed" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`container:` reaches the box; `icon:`, `title:` and `description:` each part." preview-class="grid gap-4">
        <tk:empty title="Nothing here" container:class="bg-zinc-50 dark:bg-zinc-800/50" icon:class="text-sky-500" />
    </x-showcase.example>
</x-showcase.page>
