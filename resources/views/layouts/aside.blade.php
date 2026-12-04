<tk:html>
    <tk:layout.sidebar
        :menu="[['href' => '/aside', 'label' => 'Aside']]"
        aside:id="t-aside"
        aside:aria-label="Related"
        :header:sticky="request()->boolean('sticky-header')"
    >
        {{ $slot }}

        @unless (request()->boolean('no-aside'))
            <x-slot:aside>
                <button type="button" id="t-aside-first">aside first</button>
                @for ($i = 0; $i < (int) request('aside-lines', 80); $i++)
                    <p>aside line {{ $i }}</p>
                @endfor
                <button type="button" id="t-aside-last">aside last</button>
            </x-slot:aside>
        @endunless
    </tk:layout.sidebar>
</tk:html>
