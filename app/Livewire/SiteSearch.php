<?php

namespace App\Livewire;

use App\Support\DocSearch;
use App\Support\Products;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * The search of the top bar (⌘K): the menu's pages while it is empty, then the sections of the docs
 * holding what was typed (DocSearch), of the package of the page. The pages are listed only once it is
 * opened: rendered with every page, they would outweigh its content.
 */
class SiteSearch extends Component
{
    public string $query = '';

    #[Locked]
    public bool $opened = false;

    /**
     * Kept from the page: the address of a Livewire request doesn't say which package it is.
     */
    #[Locked]
    public ?string $product = null;

    public function mount(): void
    {
        $this->product = Products::current();
    }

    public function open(): void
    {
        $this->opened = true;
    }

    public function render(): View
    {
        $site = Products::site($this->product);

        return view('livewire.site-search', [
            'typed' => trim($this->query) !== '',
            'pages' => $this->opened && trim($this->query) === '' ? ($site?->menu() ?? []) : [],
            'results' => $this->product ? DocSearch::results($this->product, $this->query) : collect(),
            'site' => $site,
        ]);
    }
}
