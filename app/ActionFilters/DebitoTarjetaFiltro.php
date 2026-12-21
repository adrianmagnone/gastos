<?php
 
namespace App\ActionFilters;

use App\Helpers\DateHelper as MiDate;

class DebitoTarjetaFiltro extends \Aiglos\Lba\Actions\FilterBase
{
    protected function setFiltersKeys()
    {
        return [ 'tarjeta', 'estado'];
    }


    protected function filtroTarjeta(&$query, $value)
    {
        $query->where('tarjeta_id', (int)$value);
    }

    protected function filtroEstado(&$query, $value)
    {
        $query->where('estado', $value);
    }

}