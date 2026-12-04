<?php

use Livewire\Component;

new class extends Component {
    public array $fileList = [
        ['id' => 1, 'name' => 'Q3 report.pdf', 'url' => '#report'],
        ['id' => 2, 'name' => 'Invoice 1042.pdf', 'url' => '#invoice'],
        ['id' => 3, 'name' => 'Contract.docx', 'url' => '#contract'],
    ];

    public array $steps = ['Create an account', 'Confirm your email'];

    public function with(): array
    {
        return ['files' => collect($this->fileList)->map(fn (array $file) => (object) $file)];
    }

    public function addStep(): void
    {
        $this->steps[] = 'Step '.(count($this->steps) + 1);
    }
};

?>
<x-showcase.page slug="list">
    <x-showcase.example
        title="Items written by hand"
        php="public array $fileList = [
    ['id' => 1, 'name' => 'Q3 report.pdf', 'url' => '#report'],
    ['id' => 2, 'name' => 'Invoice 1042.pdf', 'url' => '#invoice'],
    ['id' => 3, 'name' => 'Contract.docx', 'url' => '#contract'],
];

public function with(): array
{
    return ['files' => collect($this->fileList)->map(fn (array $file) => (object) $file)];
}"
    >
        <tk:list
            marker="none"
            class="space-y-2"
        >
            @foreach ($files as $file)
                <li wire:key="file-{{ $file->id }}">
                    <tk:link
                        :href="$file->url"
                        :label="$file->name"
                    />
                </li>
            @endforeach
        </tk:list>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the size of the item texts.">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:list :$size :items="['Size '.$size, 'Second item']" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Livewire data"
        description="`items` re-renders with the component state."
        php="public array $steps = ['Create an account', 'Confirm your email'];

public function addStep(): void
{
    $this->steps[] = 'Step '.(count($this->steps) + 1);
}"
        preview-class="grid gap-3 justify-items-start"
    >
        <tk:list marker="decimal" :items="$steps" />
        <tk:button size="sm" icon="mdi:plus" wire:click="addStep">Add step</tk:button>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`item:` attributes go to the text of each item (a `tk:text`), and `li:` to each `<li>`.">
        <tk:list
            marker="none"
            :items="['Unlimited projects', 'Priority support', 'Custom domain']"
            item:icon="mdi:check"
            item:class="text-green-700 dark:text-green-400"
            li:class="py-0.5"
        />
    </x-showcase.example>
</x-showcase.page>
