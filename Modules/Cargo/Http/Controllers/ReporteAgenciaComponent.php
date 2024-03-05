<?php

namespace Modules\Cargo\Http\Controllers;

use Livewire\Component;



class ReporteAgenciaComponent extends Component
{
    public function render()
    {
        $adminTheme = env('ADMIN_THEME', 'adminLte');
        return view('cargo::' . $adminTheme . '.pages.shipments.report-table-componente');
    }
}
