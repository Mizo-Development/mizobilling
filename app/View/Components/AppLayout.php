<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public string $pageTitle;

    public function __construct(string $pageTitle = 'Dashboard')
    {
        $this->pageTitle = $pageTitle;
    }

    public function render(): View
    {
        return view('layouts.app');
    }
}
