<?php

use Livewire\Component;

new class extends Component {
    public string $email = '';

    public array $invited = [];

    public bool $projectDeleted = false;

    public array $projects = ['Website redesign', 'Mobile app', 'Billing migration'];

    public function invite(): void
    {
        $this->validate(['email' => 'required|email']);

        $this->invited[] = $this->email;
        $this->reset('email');

        $this->modal('invite')->close();
    }

    public function deleteProject(): void
    {
        $this->projectDeleted = true;
    }

    public function restoreProject(): void
    {
        $this->projectDeleted = false;
    }

    public function removeProject(int $index): void
    {
        unset($this->projects[$index]);
    }

    public function resetProjects(): void
    {
        $this->projects = ['Website redesign', 'Mobile app', 'Billing migration'];
    }
};

?>
<x-showcase.page slug="modal">
    <x-showcase.example
        title="Usage"
        php="public string $email = '';

public function invite(): void
{
    $this->validate(['email' => 'required|email']);

    // ...
    $this->modal('invite')->close();
}"
    >
        <tk:modal
            name="invite"
            title="Invite a teammate"
            subtitle="They will get an email with a link."
        >
            <x-slot:trigger>
                <tk:button label="Invite" />
            </x-slot:trigger>

            <tk:form wire:submit="invite">
                <tk:input wire:model="email" />
            </tk:form>
        </tk:modal>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Type an email and press Enter. Invited: <strong class="text-zinc-900 dark:text-white">{{ $invited ? implode(', ', $invited) : '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Asking for confirmation"
        php="public bool $projectDeleted = false;

public function deleteProject(): void
{
    $this->projectDeleted = true;
}"
    >
        <tk:modal.confirm
            variant="delete"
            confirm="deleteProject"
        >
            <tk:button
                variant="danger"
                label="Delete project"
            />
        </tk:modal.confirm>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Project: <strong class="text-zinc-900 dark:text-white">{{ $projectDeleted ? 'deleted' : 'active' }}</strong></span>
        @if ($projectDeleted)
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="restoreProject" label="Restore" />
        @endif
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Keyboard shortcut">
        <tk:modal
            name="search"
            shortcut="mod.slash"
            variant="bare"
        >
            <div class="w-96 max-w-full rounded-xl bg-white p-4 shadow-xl dark:bg-zinc-800">
                <tk:input icon="mdi:magnify" placeholder="Search orders, customers..." />
            </div>
        </tk:modal>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Press <tk:kbd shortcut="mod.slash" /> to open it (⌘K is taken by this site's search).</span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Edges and floating" description='`position` puts the `flyout` panel on any edge: `left`, `right`, `top` or `bottom`. `floating` adds a margin and rounded corners.'>
        @foreach (['left', 'right', 'top', 'bottom'] as $position)
            <tk:modal :name="'filters-'.$position" variant="flyout" :$position title="Filters" subtitle="Narrow down the order list.">
                <x-slot:trigger>
                    <tk:button variant="outline" icon="mdi:filter" :label="ucfirst($position)" />
                </x-slot:trigger>

                <div class="grid gap-3">
                    <tk:checkbox label="Paid" />
                    <tk:checkbox label="Shipped" />
                    <tk:checkbox label="Refunded" />
                </div>
            </tk:modal>
        @endforeach

        <tk:modal name="cart" variant="floating" title="Your cart">
            <x-slot:trigger>
                <tk:button variant="outline" icon="mdi:cart" label="Floating" />
            </x-slot:trigger>

            <p class="text-sm">3 items, $129.90.</p>
        </tk:modal>
    </x-showcase.example>

    <x-showcase.example title="Sizes and backdrops" description="`size` sets the text sizes, from `xs` to `3xl`. `backdrop` is `strong`, `subtle`, `ghost` or `false`.">
        @foreach (['sm', 'lg', '2xl'] as $size)
            <tk:modal :name="'size-'.$size" :$size title="Release notes" :subtitle="'Size '.$size">
                <x-slot:trigger>
                    <tk:button variant="outline" :label="'Size '.$size" />
                </x-slot:trigger>

                <p>Orders can now be exported to CSV.</p>
            </tk:modal>
        @endforeach

        @foreach (['strong', 'subtle', 'ghost'] as $backdrop)
            <tk:modal :name="'backdrop-'.$backdrop" :$backdrop title="Backdrop" :subtitle="ucfirst($backdrop)">
                <x-slot:trigger>
                    <tk:button variant="ghost" :label="ucfirst($backdrop).' backdrop'" />
                </x-slot:trigger>
            </tk:modal>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Actions and content" description="The modal passes `actions`, `separator`, `prepend` and `append` to its section; `tk:modal.close` is a button that closes the modal it is in.">
        <tk:modal name="terms" title="Terms of service" subtitle="Last updated on March 1." separator :closable="false">
            <x-slot:trigger>
                <tk:button icon="mdi:file-document" label="Read terms" />
            </x-slot:trigger>

            <x-slot:prepend>
                <tk:icon name="mdi:scale-balance" class="size-8 text-zinc-400" />
            </x-slot:prepend>

            <div class="grid gap-4">
                <p class="text-sm">By using the service you agree to keep your account details up to date and to pay invoices within 30 days.</p>

                <div class="flex justify-end gap-2">
                    <tk:modal.close variant="ghost" label="Decline" />
                    <tk:modal.close label="Accept" />
                </div>
            </div>
        </tk:modal>
    </x-showcase.example>

    <x-showcase.example title="Not dismissible" description='`:dismissible="false"` keeps the modal open on Escape and backdrop clicks; `persist` does the same and shakes the box.'>
        <tk:modal name="required-step" title="Choose a plan" :dismissible="false">
            <x-slot:trigger>
                <tk:button variant="outline" label="Not dismissible" />
            </x-slot:trigger>

            <p class="text-sm">Pick a plan to continue, or use the close button.</p>
        </tk:modal>

        <tk:modal name="persistent" title="Unsaved changes" persist>
            <x-slot:trigger>
                <tk:button variant="outline" label="Persist" />
            </x-slot:trigger>

            <p class="text-sm">Press Escape or click outside to see the shake.</p>
        </tk:modal>
    </x-showcase.example>

    <x-showcase.example title="A trigger placed elsewhere" description="`tk:modal.trigger` opens the modal with that `name`, wherever the modal is on the page.">
        <tk:modal.trigger name="release-notes">
            <tk:button variant="outline" icon="mdi:bullhorn" label="What's new" />
        </tk:modal.trigger>

        <tk:modal name="release-notes" title="What's new">
            <p class="text-sm">Orders can now be exported to CSV.</p>
        </tk:modal>
    </x-showcase.example>

    <x-showcase.example
        title="Confirming per row"
        description="`confirm` takes the method with its arguments, and `title` changes the question."
        php="public array $projects = ['Website redesign', 'Mobile app', 'Billing migration'];

public function removeProject(int $index): void
{
    unset($this->projects[$index]);
}"
        preview-class="grid gap-2 max-w-md"
    >
        @foreach ($projects as $index => $project)
            <div wire:key="project-{{ $index }}" class="flex items-center justify-between gap-3 text-sm">
                <span>{{ $project }}</span>
                <tk:modal.confirm variant="delete" confirm="removeProject({{ $index }})" :title="'Delete '.$project.'?'">
                    <tk:button size="xs" variant="ghost" icon="mdi:delete" label="Delete" />
                </tk:modal.confirm>
            </div>
        @endforeach

        {{-- demo --}}
        @if ($projects === [])
            <tk:button size="xs" variant="outline" icon="mdi:refresh" wire:click="resetProjects" label="Restore projects" />
        @endif
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`opened` and `closed` fire on the dialog with the modal `name`. Here `opened` counts in Alpine."
    >
        <div x-data="{ opened: 0, last: null }" class="flex flex-wrap items-center gap-3">
            <tk:modal name="tracked" title="Tracked modal" x-on:opened="opened++" x-on:closed="last = $event.detail.name">
                <x-slot:trigger>
                    <tk:button label="Open" />
                </x-slot:trigger>
            </tk:modal>
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Opened <strong class="text-zinc-900 dark:text-white" x-text="opened"></strong> times, last closed: <strong class="text-zinc-900 dark:text-white" x-text="last ?? '—'"></strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<dialog>`; prefixed attributes (`section:`, `title:`, `close:`) reach the parts inside.">
        <tk:modal name="styled" title="Styled modal" class="max-w-2xl" section:class="p-8" title:class="text-blue-600" close:tooltip="Dismiss">
            <x-slot:trigger>
                <tk:button variant="outline" label="Open styled modal" />
            </x-slot:trigger>

            <p class="text-sm">A wider box with more padding.</p>
        </tk:modal>
    </x-showcase.example>
</x-showcase.page>
