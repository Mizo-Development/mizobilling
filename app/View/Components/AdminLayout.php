<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    public string $pageTitle;

    public function __construct(string $pageTitle = 'Admin')
    {
        $this->pageTitle = $pageTitle;
    }

    public function render(): View
    {
        return view('layouts.admin');
    }
}
