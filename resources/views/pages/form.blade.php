<?php

use Livewire\Component;

new class extends Component {
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $search = '';

    public string $status = 'active';

    public array $statuses = ['active' => 'Active', 'inactive' => 'Inactive'];

    public bool $editing = false;

    public string $number = '#1042';

    public string $billingEmail = '';

    public string $orderNumber = '';

    public string $orderEmail = '';

    public string $ticketSubject = '';

    public string $ticketEmail = '';

    public string $invoiceEmail = '';

    public string $fullName = '';

    public string $workEmail = '';

    public function save(): void
    {
        $this->validate(['name' => 'required', 'email' => 'required|email']);
    }

    public function saveProfile(): void
    {
        $this->validate(['name' => 'required']);
    }

    public function savePassword(): void
    {
        $this->validate(['password' => 'required|min:8']);

        $this->reset('password');
    }

    public function saveOrder(): void
    {
        $this->validate(['number' => 'required', 'status' => 'required']);

        $this->editing = false;
    }

    public function saveBillingEmail(): void
    {
        $this->validate(['billingEmail' => 'required|email']);
    }

    public function findOrder(): void
    {
        $this->validate(['orderNumber' => 'required', 'orderEmail' => 'required|email']);
    }

    public function openTicket(): void
    {
        $this->validate(['ticketSubject' => 'required', 'ticketEmail' => 'required|email']);
    }

    public function sendInvoice(): void
    {
        $this->validate(['invoiceEmail' => 'required|email']);

        session()->flash('status', 'Invoice sent to '.$this->invoiceEmail.'.');
    }

    public function createAccount(): void
    {
        $this->validate(['fullName' => 'required', 'workEmail' => 'required|email']);
    }
};

?>
<x-showcase.page slug="form">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public string $name = '';

public string $email = '';

public function save(): void
{
    $this->validate(['name' => 'required', 'email' => 'required|email']);

    // ...
}"
    >
        <tk:form wire:submit="save">
            <tk:input
                wire:model="name"
                label="Name"
            />
            <tk:input
                wire:model="email"
                label="Email"
            />
        </tk:form>
    </x-showcase.example>

    <x-showcase.example
        title="Success message"
        preview-class="grid gap-4 max-w-md"
        php="public string $name = '';

public function saveProfile(): void
{
    $this->validate(['name' => 'required']);

    // ...
}"
    >
        <tk:form
            wire:submit="saveProfile"
            success-message="Profile saved."
        >
            <tk:input
                wire:model="name"
                label="Name"
            />

            <tk:submit label="Save" />
        </tk:form>
    </x-showcase.example>

    {{-- Inside this Livewire page the form would turn into a Livewire one (wire:submit="submit"): code only. --}}
    <x-showcase.example title="A classic form, without Livewire" :live="false">
        <tk:form
            route="profile.update"
            method="put"
        >
            <tk:input
                name="name"
                label="Name"
            />
            <tk:upload name="avatar" />
        </tk:form>
    </x-showcase.example>

    <x-showcase.example
        title="In a card or a section"
        preview-class="grid gap-8"
        php="public string $name = '';

public string $password = '';

public function saveProfile(): void
{
    $this->validate(['name' => 'required']);

    // ...
}

public function savePassword(): void
{
    $this->validate(['password' => 'required|min:8']);

    // ...
}"
    >
        <tk:form.section
            wire:submit="saveProfile"
            title="Profile"
            description="How others see you on the site."
        >
            <tk:input
                wire:model="name"
                label="Name"
            />
        </tk:form.section>

        <tk:form.card
            wire:submit="savePassword"
            title="Password"
        >
            <tk:input
                type="password"
                wire:model="password"
                label="New password"
            />
        </tk:form.card>
    </x-showcase.example>

    <x-showcase.example
        title="A filter bar"
        preview-class="grid gap-4"
        php="public string $search = '';

public string $status = 'active';

public array $statuses = ['active' => 'Active', 'inactive' => 'Inactive'];"
    >
        <tk:form
            inline
            wire:submit="$refresh"
        >
            <tk:input
                wire:model="search"
                label="Search"
            />
            <tk:select
                wire:model="status"
                label="Status"
                :options="$statuses"
            />
            <tk:submit label="Filter" />
        </tk:form>
    </x-showcase.example>

    <x-showcase.example
        title="View mode"
        preview-class="grid gap-4"
        php="public bool $editing = false;

public string $number = '#1042';

public string $status = 'active';

public array $statuses = ['active' => 'Active', 'inactive' => 'Inactive'];

public function saveOrder(): void
{
    $this->validate(['number' => 'required', 'status' => 'required']);

    $this->editing = false;
}"
    >
        <tk:form.section
            :readonly="! $editing"
            wire:submit="saveOrder"
            title="Order"
        >
            <tk:input
                wire:model="number"
                label="Number"
            />
            <tk:select
                wire:model="status"
                label="Status"
                :options="$statuses"
            />
        </tk:form.section>

        {{-- demo --}}
        <div>
            <tk:switch wire:model.live="editing" label="Edit" />
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Card header"
        description="`tk:form.card` passes `description` and `icon` to the card header."
        preview-class="grid gap-4 max-w-md"
        php="public string $billingEmail = '';

public function saveBillingEmail(): void
{
    $this->validate(['billingEmail' => 'required|email']);
}"
    >
        <tk:form.card wire:submit="saveBillingEmail" title="Billing" description="Where we send your invoices." icon="mdi:email-outline" submit:label="Update email" success-message="Email updated.">
            <tk:input wire:model="billingEmail" label="Billing email" type="email" />
        </tk:form.card>
    </x-showcase.example>

    <x-showcase.example
        title="Error summary"
        description="`error-group` lists every validation error at the top; set to `only`, it hides the messages under the fields."
        preview-class="grid gap-8 md:grid-cols-2"
        php="public function findOrder(): void
{
    $this->validate(['orderNumber' => 'required', 'orderEmail' => 'required|email']);
}

public function openTicket(): void
{
    $this->validate(['ticketSubject' => 'required', 'ticketEmail' => 'required|email']);
}"
    >
        <tk:form wire:submit="findOrder" error-group :toast="false" submit:label="Find order">
            <tk:input wire:model="orderNumber" label="Order number" />
            <tk:input wire:model="orderEmail" label="Email" />
        </tk:form>

        <tk:form wire:submit="openTicket" error-group="only" :toast="false" submit:label="Open ticket">
            <tk:input wire:model="ticketSubject" label="Subject" />
            <tk:input wire:model="ticketEmail" label="Email" />
        </tk:form>
    </x-showcase.example>

    <x-showcase.example
        title="Session alert"
        description="A flashed `status` message shows as an alert at the top of the form. `alert` set to `false` removes it."
        preview-class="grid gap-4 max-w-md"
        php="public string $invoiceEmail = '';

public function sendInvoice(): void
{
    $this->validate(['invoiceEmail' => 'required|email']);

    session()->flash('status', 'Invoice sent to '.$this->invoiceEmail.'.');
}"
    >
        <tk:form wire:submit="sendInvoice" submit:label="Send invoice" submit:icon="mdi:email-fast-outline" :toast="false">
            <tk:input wire:model="invoiceEmail" label="Customer email" type="email" />
        </tk:form>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the `<form>`, `submit:` attributes reach the added button and `error-message` changes the text of the error toast."
        preview-class="grid gap-4 max-w-md"
        php="public function createAccount(): void
{
    $this->validate(['fullName' => 'required', 'workEmail' => 'required|email']);
}"
    >
        <tk:form
            wire:submit="createAccount"
            class="rounded-xl border border-dashed border-zinc-300 p-4 dark:border-white/20"
            submit:label="Create account"
            submit:icon="mdi:account-plus"
            submit:color="indigo"
            error-message="Please fix the fields in red."
        >
            <tk:input wire:model="fullName" label="Full name" />
            <tk:input wire:model="workEmail" label="Work email" />
        </tk:form>
    </x-showcase.example>
</x-showcase.page>
