<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    /**
     * @param  array<int, string>  $breadcrumbs
     */
    public function __construct(
        public string $pageTitle = '',
        public ?string $pageSubtitle = null,
    ) {}

    public function render(): View
    {
        return view('layouts.admin');
    }
}
