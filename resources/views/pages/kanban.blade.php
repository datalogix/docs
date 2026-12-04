<?php

use Livewire\Component;

new class extends Component {
    public array $board = [
        'todo' => [['id' => 7, 'title' => 'Write the docs'], ['id' => 8, 'title' => 'Fix the login bug']],
        'doing' => [['id' => 9, 'title' => 'New dashboard']],
        'done' => [['id' => 10, 'title' => 'Release 1.0']],
    ];

    public ?int $opened = null;

    public function with(): array
    {
        return ['stages' => collect($this->board)->map(fn (array $tasks) => collect($tasks)->map(fn (array $task) => (object) $task))];
    }

    public function move(string $task, string $stage, int $position): void
    {
        $moved = null;

        foreach ($this->board as $key => $tasks) {
            foreach ($tasks as $index => $candidate) {
                if ((string) $candidate['id'] === $task) {
                    $moved = $candidate;
                    unset($this->board[$key][$index]);
                    $this->board[$key] = array_values($this->board[$key]);
                }
            }
        }

        if ($moved) {
            array_splice($this->board[$stage], $position, 0, [$moved]);
        }
    }

    public function open(int $id): void
    {
        $this->opened = $id;
    }
};

?>
<x-showcase.page slug="kanban">
    <x-showcase.example
        title="Usage"
        php="public array $board = [
    'todo' => [['id' => 7, 'title' => 'Write the docs'], ['id' => 8, 'title' => 'Fix the login bug']],
    'doing' => [['id' => 9, 'title' => 'New dashboard']],
    'done' => [['id' => 10, 'title' => 'Release 1.0']],
];

public function with(): array
{
    return ['stages' => collect($this->board)->map(fn (array $tasks) => collect($tasks)->map(fn (array $task) => (object) $task))];
}

public function move(string $task, string $stage, int $position): void
{
    // Save the task's new stage and order, then render the board again.
}"
        preview-class="grid"
    >
        <tk:kanban x-on:moved="$wire.move($event.detail.card, $event.detail.column, $event.detail.position)">
            @foreach ($stages as $stage => $tasks)
                <tk:kanban.column
                    :key="$stage"
                    :heading="Str::headline($stage)"
                    :count="count($tasks)"
                    wire:key="column-{{ $stage }}"
                >
                    @foreach ($tasks as $task)
                        <tk:kanban.card
                            :key="$task->id"
                            wire:key="task-{{ $task->id }}"
                        >
                            {{ $task->title }}
                        </tk:kanban.card>
                    @endforeach
                </tk:kanban.column>
            @endforeach
        </tk:kanban>
    </x-showcase.example>

    <x-showcase.example
        title="Header and footer"
        php="public function open(int $id): void
{
    // ...
}"
        preview-class="grid gap-4"
    >
        <tk:kanban>
            <tk:kanban.column
                key="todo"
                heading="To do"
                subheading="Next sprint"
                badge="3 late"
                badge:color="red"
            >
                <x-slot:actions>
                    <tk:button
                        size="xs"
                        variant="ghost"
                        icon="mdi:dots-horizontal"
                        tooltip="Options"
                    />
                </x-slot:actions>

                <tk:kanban.card
                    key="1"
                    as="button"
                    wire:click="open(1)"
                >
                    <x-slot:header>
                        <tk:badge
                            size="sm"
                            color="blue"
                        >
                            Feature
                        </tk:badge>
                    </x-slot:header>

                    Write the docs

                    <x-slot:footer>
                        <tk:avatar
                            size="xs"
                            name="Ana Souza"
                        />
                    </x-slot:footer>
                </tk:kanban.card>

                <x-slot:footer>
                    <tk:button
                        size="sm"
                        variant="ghost"
                        icon="mdi:plus"
                    >
                        Add card
                    </tk:button>
                </x-slot:footer>
            </tk:kanban.column>
        </tk:kanban>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Opened: <strong class="text-zinc-900 dark:text-white">{{ $opened ? 'task '.$opened : '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>
</x-showcase.page>
