<?php

use Livewire\Component;

new class extends Component {
    public array $projectList = [];

    public ?string $lastAction = null;

    public function mount(): void
    {
        $this->resetProjects();
    }

    public function with(): array
    {
        return ['projects' => collect($this->projectList)->map(fn (array $project) => (object) $project)];
    }

    public function deleteAccount(): void
    {
        usleep(500000);

        $this->lastAction = 'Account deleted';
    }

    public function deleteProject(?int $id = null): void
    {
        if ($id === null) {
            $this->lastAction = 'Project deleted';

            return;
        }

        $project = collect($this->projectList)->firstWhere('id', $id);

        $this->projectList = array_values(array_filter($this->projectList, fn (array $p) => $p['id'] !== $id));
        $this->lastAction = 'Deleted '.$project['name'];
    }

    public function closeAccount(): void
    {
        $this->lastAction = 'Account closed';
    }

    public function resetProjects(): void
    {
        $this->projectList = [
            ['id' => 1, 'name' => 'Website redesign'],
            ['id' => 2, 'name' => 'Mobile app'],
        ];
    }
};

?>
<x-showcase.page slug="danger-zone">
    <x-showcase.example
        title="Usage"
        demo
        preview-class="grid gap-4"
        php="public function deleteAccount(): void
{
    // ...
}"
    >
        <tk:danger-zone modal:confirm="deleteAccount" />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Your own texts"
        preview-class="grid gap-4"
        php="public function deleteProject(): void
{
    // ...
}"
    >
        <tk:danger-zone
            title="Delete project"
            message="The project, its tasks and its files are removed for everyone."
            trigger:label="Delete project"
            trigger:icon="mdi:trash"
            modal:title="Delete this project?"
            modal:subtitle="Its 12 tasks go with it."
            modal:confirm:label="Delete project"
            modal:confirm="deleteProject"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Your own content"
        preview-class="grid gap-4"
        php="public function closeAccount(): void
{
    // ...
}"
    >
        <tk:danger-zone
            title="Close account"
            message="You can export your data before closing the account."
        >
            <div class="mt-4 flex gap-2">
                <tk:button href="#your-own-content">Export data</tk:button>
                <tk:button
                    variant="danger"
                    wire:click="closeAccount"
                >
                    Close account
                </tk:button>
            </div>
        </tk:danger-zone>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4"
        php="public array $projectList = [
    ['id' => 1, 'name' => 'Website redesign'],
    ['id' => 2, 'name' => 'Mobile app'],
];

public function with(): array
{
    return ['projects' => collect($this->projectList)->map(fn (array $project) => (object) $project)];
}

public function deleteProject(int $id): void
{
    // ...
}"
    >
        @foreach ($projects as $project)
            <tk:danger-zone
                :title="'Delete '.$project->name"
                :modal:confirm="'deleteProject('.$project->id.')'"
                wire:key="project-{{ $project->id }}"
            />
        @endforeach

        {{-- demo --}}
        <div class="flex items-center gap-3">
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetProjects">Reset</tk:button>
            <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Message as a list" description="An array in `message` renders as a list, useful to spell out what will be lost." preview-class="grid gap-4">
        <tk:danger-zone
            title="Delete workspace"
            :message="[
                'All projects and tasks are removed.',
                'Members lose access immediately.',
                'Invoices stay available for 30 days.',
            ]"
            trigger:label="Delete workspace"
        />
    </x-showcase.example>

    <x-showcase.example title="Alert styles" description="The box is a `tk:alert`: `type`, `variant`, `border` and `size` pass to it, and `trigger:variant` changes the button." preview-class="grid gap-4">
        <tk:danger-zone
            type="warning"
            border="left"
            title="Transfer ownership"
            message="You will lose admin rights over this organization."
            trigger:label="Transfer"
            trigger:variant="warning"
        />
        <tk:danger-zone size="sm" icon="mdi:alert-octagon-outline" title="Revoke all sessions" message="Every device is signed out." trigger:label="Revoke" trigger:size="sm" />
    </x-showcase.example>

    <x-showcase.example title="Prepend and actions" description="The `prepend` slot goes before the title and `actions` at the end of the row." preview-class="grid gap-4">
        <tk:danger-zone title="Archive repository" message="The repository becomes read-only for everyone." trigger:label="Archive">
            <x-slot:prepend>
                <tk:badge color="red" size="xs" class="mb-1">Admin only</tk:badge>
            </x-slot:prepend>

            <x-slot:actions>
                <tk:link href="#prepend-and-actions" class="text-sm">Learn more</tk:link>
            </x-slot:actions>
        </tk:danger-zone>
    </x-showcase.example>

    <x-showcase.example title="Events" description="`confirmed` bubbles from the confirm button, so it can be heard on the tag with Alpine." preview-class="grid gap-4">
        <div x-data="{ removed: false }" class="grid gap-3">
            <tk:danger-zone title="Remove integration" message="The Slack integration stops sending messages." @confirmed="removed = true" />

            {{-- demo --}}
            <p x-show="removed" x-cloak class="text-sm font-medium text-green-600">Integration removed.</p>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the box; `title:`, `trigger:` and `modal:` reach the parts. With `modal:auto-close` bound to `false` the dialog stays open after Confirm until the action closes it."
        preview-class="grid gap-4"
    >
        <tk:danger-zone
            class="shadow-sm"
            border="left"
            title:level="2"
            trigger:class="mt-6"
            trigger:size="sm"
            modal:confirm="deleteAccount"
            :modal:auto-close="false"
        />
    </x-showcase.example>
</x-showcase.page>
