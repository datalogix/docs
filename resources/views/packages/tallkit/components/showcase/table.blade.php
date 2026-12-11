{{--
    A reference table: `columns` maps a row key to its header (by default the keys of the rows); cells are inline HTML from the docs.
    The first column is the name (prop, slot, event or prefix), shown in code style.
--}}
@props(['columns' => null, 'rows'])

@php
    $columns ??= collect(array_keys($rows[0] ?? []))->mapWithKeys(fn ($key) => [$key => Str::ucfirst($key)])->all();
@endphp

<div class="overflow-x-auto rounded-xl ring-1 ring-zinc-950/10 dark:ring-white/10">
    <table class="site-table w-full min-w-[36rem] text-left text-sm">
        <thead>
            <tr>
                @foreach ($columns as $header)
                    <th scope="col">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    @foreach (array_keys($columns) as $index => $key)
                        <td @class([
                            'site-name whitespace-nowrap' => $index === 0,
                            'site-type' => $key === 'type' || $key === 'detail',
                            'site-default' => $key === 'default',
                        ])>{!! $row[$key] ?? '' !!}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
