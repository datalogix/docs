<?php

use Illuminate\Support\Str;
use Livewire\Component;
use TALLKit\Livewire\ConfirmsSimilar;
use TALLKit\Livewire\Similar;

new class extends Component
{
    use ConfirmsSimilar;

    public array $categories = ['Foods', 'Drinks', 'Camisetas', 'Calçados'];

    #[Similar]
    public string $name = '';

    public array $matches = [];

    public ?string $lastAction = null;

    public function mount(): void
    {
        $this->resetMatches();
    }

    protected function rules(): array
    {
        return ['name' => 'required|max:255'];
    }

    // The site has no categories table: the same rule as querySimilar, over an array.
    protected function findSimilar(): iterable
    {
        $slug = Str::slug($this->name);

        return collect($this->categories)
            ->filter(function ($category) use ($slug) {
                $other = Str::slug($category);

                if (min(strlen($slug), strlen($other)) >= 3 && (str_contains($other, $slug) || str_contains($slug, $other))) {
                    return true;
                }

                similar_text($slug, $other, $percent);

                return $percent >= 75;
            })
            ->map(fn ($category, $id) => ['id' => $id, 'name' => $category] + (Str::slug($category) === $slug ? ['same' => true] : []));
    }

    protected function storeSimilar(): void
    {
        $this->categories[] = $this->name;

        $this->reset('name');
        $this->toast('Category created.', type: 'success');
    }

    public function useExisting(int $id): void
    {
        $this->lastAction = 'Using '.$this->categories[$id];
    }

    public function forceCreate(): void
    {
        $this->lastAction = 'Customer registered';
        $this->matches = [];
    }

    public function clearMatches(): void
    {
        $this->lastAction = 'Cancelled';
        $this->matches = [];
    }

    public function resetMatches(): void
    {
        $this->matches = [
            ['id' => 7, 'name' => 'Ana Souza'],
            ['id' => 9, 'name' => 'Ana Souza Lima'],
        ];
    }

    public function resetCategories(): void
    {
        $this->reset('categories', 'name', 'similar');
        $this->resetValidation();
    }
};

?>
<x-showcase.page slug="similar">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="use ConfirmsSimilar;

public array $categories = ['Foods', 'Drinks', 'Camisetas', 'Calçados'];

#[Similar]
public string $name = '';

protected function rules(): array
{
    return ['name' => 'required|max:255'];
}

// No categories table here: the same rule as querySimilar, over an array.
protected function findSimilar(): iterable
{
    $slug = Str::slug($this->name);

    return collect($this->categories)
        ->filter(function ($category) use ($slug) {
            $other = Str::slug($category);

            if (min(strlen($slug), strlen($other)) >= 3 && (str_contains($other, $slug) || str_contains($slug, $other))) {
                return true;
            }

            similar_text($slug, $other, $percent);

            return $percent >= 75;
        })
        ->map(fn ($category, $id) => ['id' => $id, 'name' => $category] + (Str::slug($category) === $slug ? ['same' => true] : []));
}

protected function storeSimilar(): void
{
    $this->categories[] = $this->name;

    $this->reset('name');
    $this->toast('Category created.', type: 'success');
}"
    >
        <tk:form
            wire:submit="saveSimilar"
            :submit="! $similar"
        >
            <tk:input
                name="name"
                label="Name"
                wire:model.live.debounce.400ms="name"
            />

            <tk:similar />
        </tk:form>

        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm text-zinc-500">Categories: <strong class="text-zinc-900 dark:text-white">{{ implode(', ', $categories) }}</strong></span>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetCategories">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Using an existing record"
        preview-class="grid gap-4 max-w-md"
        php="public function useExisting(int $id): void
{
    $this->lastAction = 'Using '.$this->categories[$id];
}"
    >
        <tk:similar
            :items="[['id' => 0, 'name' => 'Foods'], ['id' => 1, 'name' => 'Drinks']]"
            value="Food"
            select="useExisting"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Linking to the record"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:similar
            :items="[['id' => 'button', 'name' => 'Button'], ['id' => 'badge', 'name' => 'Badge']]"
            value="Butto"
            :href="fn ($item) => url('components/'.$item['id'])"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Other fields as key and label"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:similar
            :items="[['uuid' => '9b1d6c2e', 'email' => 'ana@example.com'], ['uuid' => '4f7a0e91', 'email' => 'ana.souza@example.com']]"
            value="ana"
            item-key="uuid"
            item-label="email"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Without the trait"
        preview-class="grid gap-4 max-w-md"
        php="public array $matches = [
    ['id' => 7, 'name' => 'Ana Souza'],
    ['id' => 9, 'name' => 'Ana Souza Lima'],
];

public function forceCreate(): void
{
    // ...
    $this->matches = [];
}

public function clearMatches(): void
{
    $this->matches = [];
}"
    >
        <tk:similar
            :items="$matches"
            title="This customer may already exist"
            message="Register a new customer anyway?"
            confirm="forceCreate"
            cancel="clearMatches"
            confirm:label="Register"
        />

        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetMatches">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Other attributes go to the alert (`type`, `variant`, `border`, `size`); `items:` (the panel), `item:`, `select:` (each row button), `actions:`, `confirm:` and `cancel:` reach the parts."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:similar
            :items="[['id' => 0, 'name' => 'Foods'], ['id' => 1, 'name' => 'Food & drinks']]"
            value="Food"
            select="useExisting"
            select:label="Open"
            border="left"
            size="sm"
            confirm:variant="primary"
        />
    </x-showcase.example>
</x-showcase.page>
