<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {
    public string $verificationCode = '';

    public string $status = '';

    public string $lastPin = '';

    public function verify(): void
    {
        usleep(400_000);

        $this->status = $this->verificationCode === '123456' ? 'Verified' : 'Invalid code';
    }

    #[On('pinEntered')]
    public function pinEntered(string $value): void
    {
        $this->lastPin = str_repeat('•', strlen($value));
    }
};

?>
<x-showcase.page slug="otp">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public string $verificationCode = '';"
    >
        <tk:otp
            wire:model="verificationCode"
            label="Verification code"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$verificationCode: <strong class="font-mono text-zinc-900 dark:text-white" x-text="$wire.verificationCode || '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Texts, placeholder and size"
        description="The field props work here: `description`, `help`, `size`, and a `placeholder` shown in every box."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:otp
            name="email_code"
            label="Email code"
            description="We sent a code to jane@example.com."
            help="The code expires in 10 minutes."
            placeholder="0"
            size="lg"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Submitting when complete"
        preview-class="grid gap-4 max-w-md"
        php="public string $verificationCode = '';

public string $status = '';

public string $lastPin = '';

public function verify(): void
{
    $this->status = $this->verificationCode === '123456' ? 'Verified' : 'Invalid code';
}

#[On('pinEntered')]
public function pinEntered(string $value): void
{
    $this->lastPin = str_repeat('•', strlen($value));
}"
    >
        <form wire:submit="verify">
            <tk:otp
                wire:model="verificationCode"
                submit="auto"
            />
        </form>

        <tk:otp
            name="pin"
            submit="pinEntered"
            private
            format="9999"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Status: <strong class="text-zinc-900 dark:text-white">{{ $status ?: '—' }}</strong> (try 123456), PIN received: <strong class="font-mono text-zinc-900 dark:text-white">{{ $lastPin ?: '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`completed` and `incomplete` fire on the tag with the code in `$event.detail.value`, here to enable the button only when the code is complete."
        preview-class="grid gap-4 max-w-md"
    >
        <div x-data="{ ready: false }" class="grid gap-3">
            <tk:otp name="login_code" label="Login code" x-on:completed="ready = true" x-on:incomplete="ready = false" x-on:cleared="ready = false" />

            <div>
                <tk:button icon="mdi:login" x-bind:disabled="! ready">Sign in</tk:button>
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Custom layout"
        description="Write `tk:otp.group`, `tk:otp.input` and `tk:otp.separator` in the slot for a layout of your own; `label` changes the separator."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:otp name="backup_code" label="Backup code">
            <tk:otp.group>
                <tk:otp.input />
                <tk:otp.input />
                <tk:otp.input />
            </tk:otp.group>
            <tk:otp.separator label="·" />
            <tk:otp.group>
                <tk:otp.input />
                <tk:otp.input />
                <tk:otp.input />
            </tk:otp.group>
        </tk:otp>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the row of boxes and `input:class` to each box."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:otp name="access_code" label="Access code" class="gap-3" input:class="font-mono text-xl text-indigo-600 dark:text-indigo-400" />
    </x-showcase.example>
</x-showcase.page>
