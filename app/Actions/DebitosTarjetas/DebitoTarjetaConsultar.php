<?php

namespace App\Actions\DebitosTarjetas;

use App\Helpers\DateHelper as MiDate;
use App\Models\CompraTarjeta;

class DebitoTarjetaConsultar extends DebitoTarjetaEditar
{
    function __construct()
    {
        parent::__construct();

        $this->editView   = 'debitos_tarjetas.view';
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