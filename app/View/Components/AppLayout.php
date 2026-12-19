<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Slot-based layout used by <x-app-layout> (profile pages).
     * Named "layouts.account" because layouts/app.blade.php is the
     * @yield-based public layout used by the landing and upcycle pages.
     */
    public function render(): View
    {
        return view('layouts.account');
    }
}
