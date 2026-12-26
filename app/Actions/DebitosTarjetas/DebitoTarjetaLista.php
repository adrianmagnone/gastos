<?php

namespace App\Actions\DebitosTarjetas;

use Aiglos\Lba\Actions\SelectAction;
use App\Models\CompraTarjeta;
 
class DebitoTarjetaLista extends SelectAction
{
    function __construct()
    {
        $this->viewList = 'debitos_tarjetas.index';
        parent::__construct(CompraTarjeta::class);
    }

    public function requestKey()
    {
        return 'DebitosTarjetas.Consulta';
    }

    protected function setSelectionFilter(&$query)
    {
        $query->where('tipo', \App\Enums\TiposCompraTarjeta::DEBITO);
    }

    protected function setFilterClass() 
    {
        return \App\ActionFilters\DebitoTarjetaFiltro::class;
    }

    protected function setFieldSustitute()
    {
        return [
            'categoria'  => 'categoria_id'
        ];
    }

    protected function setSearchFields()
    {
        return ['descripcion'];
    }

    protected function aditionalDataForList()
    {
        return [
            'listaTarjetas'  => \App\Models\Tarjeta::all(),
            'estadosDebitos' => \App\Enums\EstadosCompraTarjeta::toArray()
        ];
    }

    protected function createRecord(&$modelData)
    {
        $record = new \stdClass();

        $record->id            = $modelData->id;
        $record->fecha         = $modelData->fecha_format;
        $record->descripcion   = $modelData->descripcion;
        $record->categoria     = $modelData->descripcion_categoria;
        $record->total         = $modelData->total_format;
        $record->importe_cuota = $modelData->importe_cuota_format;
        $record->cuotas        = $modelData->cuotas;
        $record->pendientes    = $modelData->cuotasPendientes;
        $record->estado        = $modelData->descripcionEstado;
        $record->cancelado     = $modelData->estado?->estaCancelada() ? 1 : 0;

        $record->puedeEditar   = $record->cancelado ? false : true;
        $record->puedeEliminar = $record->cancelado ? false : true;

        return $record;
    }
}