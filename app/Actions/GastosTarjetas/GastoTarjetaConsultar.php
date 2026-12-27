<?php

namespace App\Actions\GastosTarjetas;

use App\Helpers\DateHelper as MiDate;
use App\Models\CompraTarjeta;

class GastoTarjetaConsultar extends GastoTarjetaEditar
{
    function __construct()
    {
        parent::__construct();

        $this->editView   = 'gastos_tarjetas.view';
    }

    protected function aditionalDataForEdit(&$entidad = null)
    {
        return [
            'detallePagos'   => \App\Models\DetallePagoTarjeta::with('pago')
                                    ->where('compra_id', $entidad->id)
                                    ->orderBy('id', 'desc')
                                    ->get(),
        ];
    }

}