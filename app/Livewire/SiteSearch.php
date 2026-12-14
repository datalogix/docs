<?php

namespace App\Livewire;

use App\Support\DocSearch;
use App\Support\Products;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * The search of the top bar (⌘K): the menu's pages while it is empty, then the sections of the docs
 * holding what was typed (DocSearch), of the package of the request's host.
 */
class SiteSearch extends Component
{
    public string $query = '';

    public function render(): View
    {
        $product = Products::current();
        $site = Products::site($product);

        return view('livewire.site-search', [
            'typed' => trim($this->query) !== '',
            'pages' => trim($this->query) === '' ? ($site?->menu() ?? []) : [],
            'results' => $product ? DocSearch::results($product, $this->query) : collect(),
            'site' => $site,
        ]);
    }
}
