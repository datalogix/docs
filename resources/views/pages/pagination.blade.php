<?php

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public int $perPage = 10;

    public function with(): array
    {
        return [
            'users' => User::query()->paginate(10),
            'customers' => User::query()->paginate($this->perPage, pageName: 'customers'),
            'posts' => User::query()->simplePaginate(4, pageName: 'posts'),
            'orders' => collect(['#1042', '#1043', '#1044']),
        ];
    }
};

?>
<x-showcase.page slug="pagination">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4"
        php="use WithPagination;

public function with(): array
{
    return ['users' => User::query()->paginate(10)];
}"
    >
        @foreach ($users as $user)
            <p wire:key="user-{{ $user->id }}">{{ $user->name }}</p>
        @endforeach

        <tk:pagination :paginator="$users" />
    </x-showcase.example>

    <x-showcase.example
        title="Choosing the page size"
        preview-class="grid gap-4"
        php="use WithPagination;

public int $perPage = 10;

public function with(): array
{
    return ['customers' => User::query()->paginate($this->perPage, pageName: 'customers')];
}"
    >
        {{-- demo --}}
        <p class="text-sm text-zinc-500">On this page: <strong class="text-zinc-900 dark:text-white">{{ $customers->pluck('name')->join(', ') }}</strong></p>
        {{-- /demo --}}

        <tk:pagination
            :paginator="$customers"
            :per-page="[10, 25, 50]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Simple and cursor paginators"
        preview-class="grid gap-4"
        php="use WithPagination;

public function with(): array
{
    return ['posts' => User::query()->simplePaginate(4, pageName: 'posts')];
}"
    >
        {{-- demo --}}
        <p class="text-sm text-zinc-500">On this page: <strong class="text-zinc-900 dark:text-white">{{ $posts->pluck('name')->join(', ') }}</strong></p>
        {{-- /demo --}}

        <tk:pagination :paginator="$posts" />
    </x-showcase.example>

    <x-showcase.example
        title="A plain collection"
        preview-class="grid gap-4"
        php="public function with(): array
{
    return ['orders' => collect(['#1042', '#1043', '#1044'])];
}"
    >
        <tk:pagination
            :paginator="$orders"
            :separator="false"
            dense
        />
    </x-showcase.example>

    <x-showcase.example
        title="Custom layout"
        preview-class="grid gap-4"
        php="use WithPagination;

public function with(): array
{
    return ['users' => User::query()->paginate(10)];
}"
    >
        <tk:pagination :paginator="$users">
            @scope('results', $paginator)
                <div class="flex items-center justify-between">
                    <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
                    <div class="flex gap-1">
                        <tk:pagination.prev-page />
                        <tk:pagination.next-page />
                    </div>
                </div>
            @endscope
        </tk:pagination>

        <tk:pagination :paginator="$users">
            @scope('links', $paginator, $elements)
                @foreach ($elements as $element)
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <tk:pagination.page :$page />
                        @endforeach
                    @else
                        <span aria-hidden="true">{{ $element }}</span>
                    @endif
                @endforeach
            @endscope
        </tk:pagination>
    </x-showcase.example>

    <x-showcase.example title="Sizes and density" description="`size` goes from `xs` to `3xl`; `dense` uses less padding and `:each-side` limits the page numbers around the current one." preview-class="grid gap-4">
        @foreach (['xs', 'sm', 'lg'] as $size)
            <tk:pagination :paginator="$users" :$size dense :each-side="1" :scroll-to="false" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Without some parts" description='`:total="false"` hides the summary; `:first-page` and `:last-page` set to `false` remove the end buttons.' preview-class="grid gap-4">
        <tk:pagination :paginator="$users" :total="false" :first-page="false" :last-page="false" :scroll-to="false" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Prefixed attributes reach the parts: `page:` each number, `prev-page:` and `next-page:` the arrows, `results:` the summary." preview-class="grid gap-4">
        <tk:pagination
            :paginator="$users"
            size="sm"
            :each-side="1"
            page:variant="ghost"
            prev-page:icon="mdi:arrow-left"
            next-page:icon="mdi:arrow-right"
            results:class="italic"
            :scroll-to="false"
        />
    </x-showcase.example>
<
</x-showcase.page>
