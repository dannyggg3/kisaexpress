<?php

namespace Modules\Cargo\Http\Controllers;

use Livewire\Component;



class ReporteAgencia extends Component
{
    public function render()
    {
        $adminTheme = env('ADMIN_THEME', 'adminLte');
        return view('cargo::' . $adminTheme . '.pages.shipments.report-table');
    }
}
