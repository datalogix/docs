<?php

use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public $photo;

    public array $docs = [];

    public $avatar;

    public array $attachments = [];

    public array $files = [];

    public array $photos = [];

    public $invoice;

    public array $types = ['contract' => 'Articles of association', 'tax' => 'Tax certificate', 'bank' => 'Bank details'];

    public array $documents = [];

    public $contract;

    public $receipt;

    public array $reports = [];
};

?>
<x-showcase.page slug="upload">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-lg"
        php="use Livewire\WithFileUploads;

public $photo;"
    >
        <tk:upload
            wire:model="photo"
            label="Photo"
            accept="image/*"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Uploaded: <strong class="text-zinc-900 dark:text-white">{{ $photo ? $photo->getClientOriginalName() : '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Several files"
        preview-class="grid gap-4 max-w-lg"
        php="use Livewire\WithFileUploads;

public array $docs = [];"
    >
        <tk:upload
            wire:model="docs"
            multiple
            max-files="5"
            max-size="10240"
            accept=".pdf,.docx"
            label="Documents"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Files: <strong class="text-zinc-900 dark:text-white">{{ collect($docs)->map->getClientOriginalName()->join(', ') ?: '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Layouts"
        preview-class="grid gap-6 max-w-lg"
        php="use Livewire\WithFileUploads;

public $avatar;

public array $attachments = [];

public array $files = [];

public array $photos = [];"
    >
        <tk:upload
            wire:model="avatar"
            variant="avatar"
        />
        <tk:upload
            wire:model="attachments"
            variant="button"
            multiple
        />
        <tk:upload
            wire:model="files"
            variant="list"
            multiple
        />
        <tk:upload
            wire:model="photos"
            variant="gallery"
            multiple
            accept="image/*"
        />
    </x-showcase.example>

    <x-showcase.example
        title="One line, and required documents"
        preview-class="grid gap-6"
        php="use Livewire\WithFileUploads;

public $invoice;

public array $types = ['contract' => 'Articles of association', 'tax' => 'Tax certificate', 'bank' => 'Bank details'];

public array $documents = [];"
    >
        <tk:upload
            wire:model="invoice"
            variant="inline"
            label="Invoice"
            accept=".pdf"
        />

        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ($types as $type => $label)
                <tk:upload
                    wire:model="documents.{{ $type }}"
                    variant="document"
                    :$label
                    wire:key="document-{{ $type }}"
                />
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Hint and drop area"
        description="`hint` replaces the text built from the limits (`false` removes it), `droppable` set to `false` only opens the file dialog, and the slot replaces the content of the drop area."
        preview-class="grid gap-4 max-w-lg"
        php="public $contract;

public $receipt;"
    >
        <tk:upload wire:model="contract" accept=".pdf" hint="Signed PDF, up to 5 MB." max-size="5120" :droppable="false" label="Contract" />
        <tk:upload wire:model="receipt" :hint="false" label="Receipt">
            <div class="grid justify-items-center gap-1 text-sm text-zinc-500">
                <tk:icon name="mdi:receipt-text-outline" class="size-8" />
                <span>Drop the receipt here</span>
            </div>
        </tk:upload>
    </x-showcase.example>

    <x-showcase.example title="Field props and states" description="`description`, `help` and `size` work as on any field; `disabled` blocks the area." preview-class="grid gap-4 max-w-lg">
        <tk:upload name="cover" label="Cover image" description="Shown at the top of the article." help="At least 1200 × 630 pixels." size="sm" accept="image/*" />
        <tk:upload name="locked_upload" label="Disabled" disabled />
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the element around everything; prefixed attributes reach the drop area (`dropzone:`), each tile (`tile:`) and the hint (`hint:`)."
        preview-class="grid gap-4 max-w-lg"
        php="public array $reports = [];"
    >
        <tk:upload wire:model="reports" multiple label="Reports" class="max-w-lg" dropzone:class="border-indigo-400" tile:class="bg-zinc-50 dark:bg-white/5" hint:class="italic" />
    </x-showcase.example>
</x-showcase.page>
