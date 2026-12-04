<?php

use Livewire\Component;

new class extends Component {
    public string $snippet = <<<'PHP'
        <?php

        namespace App\Models;

        use Illuminate\Database\Eloquent\Model;

        class Order extends Model
        {
            protected $fillable = ['number', 'customer_id', 'total'];
        }
        PHP;

    public string $migration = '';

    public string $command = 'php artisan migrate';

    public int $runs = 0;

    public function mount(): void
    {
        $this->migration = implode("\n", array_merge(
            ['Schema::create(\'orders\', function (Blueprint $table) {', '    $table->id();'],
            array_map(fn ($column) => "    \$table->string('{$column}');", ['number', 'status', 'currency', 'channel', 'coupon', 'notes', 'shipping_method', 'tracking_code', 'billing_name', 'billing_email', 'billing_phone', 'billing_city']),
            ['    $table->timestamps();', '});'],
        ));
    }

    public function run(): void
    {
        $this->runs++;
    }
};

?>
<x-showcase.page slug="code">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4"
        php="public string $snippet = <<<'PHP'
    &lt;?php

    namespace App\Models;
    ...
    PHP;"
    >
        <tk:code
            :code="$snippet"
            language="php"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Title and copy button"
        preview-class="grid gap-4"
        php="public string $snippet = <<<'PHP'
    &lt;?php

    namespace App\Models;
    ...
    PHP;"
    >
        <tk:code
            :code="$snippet"
            language="php"
            title="app/Models/Order.php"
            copyable
        />
    </x-showcase.example>

    <x-showcase.example
        title="A long block"
        preview-class="grid gap-4"
        php="public string $migration = <<<'PHP'
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('number');
        // ... 14 more lines
    });
    PHP;"
    >
        <tk:code
            :code="$migration"
            language="php"
            max-lines="12"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Your own buttons in the header"
        preview-class="grid gap-3"
        php="public string $command = 'php artisan migrate';

public function run(): void
{
    // ...
}"
    >
        <tk:code
            :code="$command"
            language="bash"
            title="Terminal"
            copyable
        >
            <x-slot:actions>
                <tk:button
                    size="xs"
                    variant="ghost"
                    icon="mdi:play"
                    tooltip="Run"
                    wire:click="run"
                />
            </x-slot:actions>
        </tk:code>

        {{-- demo --}}
        <p class="text-sm text-zinc-500">Runs: <strong class="text-zinc-900 dark:text-white">{{ $runs }}</strong></p>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" preview-class="grid gap-4" description="Classes go to the box; `header:`, `title:`, `copy:`, `body:` and `highlight:` reach the parts.">
        <tk:code
            code="npm run build"
            language="bash"
            title="package.json script"
            copyable
            class="rounded-none bg-zinc-950 ring-0 dark:bg-zinc-900"
            header:class="border-white/10"
            title:class="text-zinc-400"
            highlight:class="text-zinc-100"
        />
    </x-showcase.example>
</x-showcase.page>
