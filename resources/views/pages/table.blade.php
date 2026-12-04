<?php

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public array $selected = [];

    public array $orders = [
        ['id' => 1, 'number' => '#1042', 'customer' => ['name' => 'Ana Souza'], 'status' => 'paid', 'total' => 129.9, 'total_formatted' => 'R$ 129,90', 'shipped' => true],
        ['id' => 2, 'number' => '#1043', 'customer' => ['name' => 'Bruno Reis'], 'status' => 'pending', 'total' => 89.5, 'total_formatted' => 'R$ 89,50', 'shipped' => false],
        ['id' => 3, 'number' => '#1044', 'customer' => ['name' => 'Caio Lima'], 'status' => 'overdue', 'total' => 340, 'total_formatted' => 'R$ 340,00', 'shipped' => false],
        ['id' => 4, 'number' => '#1045', 'customer' => ['name' => 'Davi Luz'], 'status' => 'paid', 'total' => 52.75, 'total_formatted' => 'R$ 52,75', 'shipped' => true],
    ];

    public array $goalList = [
        ['id' => 1, 'name' => 'Training', 'target' => 120, 'children' => [
            ['id' => 2, 'name' => 'Workshops', 'target' => 80, 'children' => [['id' => 3, 'name' => 'Online', 'target' => 30]]],
            ['id' => 4, 'name' => 'Mentoring', 'target' => 40],
        ]],
        ['id' => 5, 'name' => 'Events', 'target' => 60, 'children' => [['id' => 6, 'name' => 'Fairs', 'target' => 60]]],
    ];

    public function with(): array
    {
        return [
            'users' => User::query()->limit(5)->get(),
            'goals' => collect($this->goalList),
        ];
    }

    public function archive(int $id): void
    {
        $this->orders = array_values(array_filter($this->orders, fn ($order) => $order['id'] !== $id));
    }

    public function resetOrders(): void
    {
        $this->reset('orders');
    }
};

?>
<x-showcase.page slug="table">
    <x-showcase.example title="Usage" preview-class="grid gap-4" php="use WithPagination;">
        <tk:table
            :rows="App\Models\User::query()"
            :cols="['name' => 'Name', 'email' => 'Email', 'created_at' => 'Joined']"
            sortable
        />
    </x-showcase.example>

    <x-showcase.example
        title="Rows from data"
        preview-class="grid gap-4"
        php="public array $orders = [
    ['id' => 1, 'number' => '#1042', 'customer' => ['name' => 'Ana Souza'], 'total' => 129.9, 'total_formatted' => 'R$ 129,90'],
    ['id' => 2, 'number' => '#1043', 'customer' => ['name' => 'Bruno Reis'], 'total' => 89.5, 'total_formatted' => 'R$ 89,50'],
    // ...
];"
    >
        <tk:table
            :rows="$orders"
            :cols="['number' => 'Order', 'customer.name' => 'Customer', 'total_formatted' => 'Total', 'actions' => '']"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Cell templates in Blade"
        preview-class="grid gap-4"
        php="public function with(): array
{
    return ['users' => User::query()->limit(5)->get()];
}"
    >
        <tk:table
            :rows="$users"
            :cols="['name' => 'Name', 'email' => 'Email']"
        >
            @scope('row_name', $row)
                <a href="#user-{{ $row->id }}">{{ $row->name }}</a>
            @endscope
        </tk:table>
    </x-showcase.example>

    <x-showcase.example
        title="Selection and expandable rows"
        preview-class="grid gap-4"
        php="public array $selected = [];

public function with(): array
{
    return ['users' => User::query()->limit(5)->get()];
}"
    >
        <tk:table
            :rows="$users"
            :cols="['name' => 'Name', 'email' => 'Email']"
            row-selection
            x-effect="$wire.selected = selectedIds"
            :row-expanded="fn ($user) => $user->name.' joined '.$user->created_at->diffForHumans().'.'"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$selected: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.selected)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Totals and nested rows"
        preview-class="grid gap-4"
        php="public array $goalList = [
    ['id' => 1, 'name' => 'Training', 'target' => 120, 'children' => [
        ['id' => 2, 'name' => 'Workshops', 'target' => 80, 'children' => [['id' => 3, 'name' => 'Online', 'target' => 30]]],
        ['id' => 4, 'name' => 'Mentoring', 'target' => 40],
    ]],
    ['id' => 5, 'name' => 'Events', 'target' => 60, 'children' => [['id' => 6, 'name' => 'Fairs', 'target' => 60]]],
];

public function with(): array
{
    return ['goals' => collect($this->goalList)];
}"
    >
        <tk:table
            :rows="$goals"
            :cols="['name' => 'Goal', 'target' => ['label' => 'Target', 'align' => 'right']]"
            :footer="['name' => 'Total', 'target' => $goals->sum('target')]"
            tree
        />
    </x-showcase.example>

    <x-showcase.example
        title="Columns the user controls"
        preview-class="grid gap-4"
        php="public function with(): array
{
    return ['users' => User::query()->limit(5)->get()];
}"
    >
        <tk:table
            :rows="$users"
            toggleable
            draggable
            resizable
            pinnable
            persist="users"
        />
    </x-showcase.example>
    <x-showcase.example title="Looks" description="`border`, `striped`, `hover` and `vertical-lines` change the look; `dense` reduces the padding and `:horizontal-lines='false'` removes the lines between rows." preview-class="grid gap-6">
        <tk:table :rows="$orders" :cols="['number' => 'Order', 'customer.name' => 'Customer', 'total' => 'Total']" border striped hover vertical-lines />
        <tk:table :rows="$orders" :cols="['number' => 'Order', 'customer.name' => 'Customer', 'total' => 'Total']" dense :horizontal-lines="false" />
    </x-showcase.example>

    <x-showcase.example
        title="Row numbers, alignment and actions"
        description="A `row_index` column numbers the rows, a column given as an array takes props such as `align`, and an `actions` column is narrow and centered; here its cells call a Livewire action."
        php="public function archive(int $id): void
{
    $this->orders = array_values(array_filter($this->orders, fn ($order) => $order['id'] !== $id));
}"
        preview-class="grid gap-4"
    >
        <tk:table
            :rows="$orders"
            :cols="['row_index' => '#', 'number' => 'Order', 'customer.name' => 'Customer', 'status' => 'Status', 'total' => ['label' => 'Total', 'align' => 'right'], 'actions' => '']"
            cell-total:class="tabular-nums"
        >
            @scope('row_status', $row)
                <tk:badge :color="['paid' => 'green', 'pending' => 'amber', 'overdue' => 'red'][$row['status']]">
                    {{ ucfirst($row['status']) }}
                </tk:badge>
            @endscope

            @scope('row_actions', $row)
                <tk:button size="xs" variant="ghost" icon="mdi:archive-outline" tooltip="Archive" wire:click="archive({{ $row['id'] }})" />
            @endscope
        </tk:table>

        {{-- demo --}}
        <div>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetOrders">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sticky header and columns" description="`sticky` keeps the header at the top of a scroll area with a height (`area:class`); a column with `'sticky' => true` stays in place while the table scrolls sideways." preview-class="grid gap-4 max-w-md">
        <tk:table
            :rows="App\Models\User::query()->limit(10)->get()"
            :cols="['name' => ['label' => 'Name', 'sticky' => true], 'email' => ['label' => 'Email', 'class' => 'min-w-80'], 'created_at' => 'Joined']"
            :pagination="false"
            sticky
            border
            area:class="max-h-64"
        />
    </x-showcase.example>

    <x-showcase.example title="Empty state and footer" description="`no-records` sets the message when there are no rows; the `footer` slot adds a `<tfoot>` row spanning every column." preview-class="grid gap-6">
        <tk:table :rows="[]" :cols="['number' => 'Order', 'customer.name' => 'Customer']" no-records="No orders yet" />

        <tk:table :rows="$orders" :cols="['number' => 'Order', 'customer.name' => 'Customer', 'total' => 'Total']">
            <x-slot:footer>
                {{ count($orders) }} orders · R$ {{ number_format(array_sum(array_column($orders, 'total')), 2, ',', '.') }}
            </x-slot:footer>
        </tk:table>
    </x-showcase.example>

    <x-showcase.example title="Written by hand" description="For full control, write `tk:table.columns`, `tk:table.rows`, `tk:table.row`, `tk:table.cell` and `tk:table.footer` yourself." preview-class="grid gap-4">
        <tk:table>
            <tk:table.columns>
                <tk:table.column name="customer" label="Customer" />
                <tk:table.column name="total" label="Total" align="end" />
            </tk:table.columns>

            <tk:table.rows>
                @foreach ($orders as $order)
                    <tk:table.row wire:key="order-{{ $order['id'] }}">
                        <tk:table.cell>
                            <tk:avatar.profile :name="$order['customer']['name']" :description="$order['number']" size="sm" color="auto" />
                        </tk:table.cell>
                        <tk:table.cell align="end" class="tabular-nums">{{ $order['total_formatted'] }}</tk:table.cell>
                    </tk:table.row>
                @endforeach
            </tk:table.rows>

            <tk:table.footer>Prices include taxes.</tk:table.footer>
        </tk:table>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Prefixes reach the parts: `container:` the outer box, `column-<key>:` one header, `cell-<key>:` one column's cells." preview-class="grid gap-4">
        <tk:table
            :rows="$orders"
            :cols="['number' => 'Order', 'customer.name' => 'Customer', 'total' => 'Total']"
            striped
            container:class="shadow-sm"
            column-total:align="right"
            cell-total:class="font-medium tabular-nums"
        />
    </x-showcase.example>

    <x-showcase.example title="A column that is always shown" description="With `toggleable`, a column given `'toggleable' => false` has no hide button. The table fires `column-toggled` with the column `name` and whether it is `visible`." preview-class="grid gap-4">
        <div x-data="{ last: '—' }" class="grid gap-3">
            <tk:table
                :rows="$orders"
                :cols="['number' => ['label' => 'Order', 'toggleable' => false], 'customer.name' => 'Customer', 'status' => 'Status', 'total' => 'Total']"
                toggleable
                x-on:column-toggled="last = $event.detail.name + ($event.detail.visible ? ' shown' : ' hidden')"
            />

            {{-- demo --}}
            <span class="text-sm text-zinc-500">Last change: <strong class="text-zinc-900 dark:text-white" x-text="last"></strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>
</x-showcase.page>
