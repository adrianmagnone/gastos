<?php

namespace App\Actions\GastosTarjetas;

use Aiglos\Lba\Actions\SelectAction;
use App\Helpers\Formatter;

use App\Models\CompraTarjeta;
use App\Models\DetallePagoTarjeta;

use App\Enums\TiposCompraTarjeta;
use App\Enums\EstadosCompraTarjeta;
 
class GastoTarjetaPendiente extends SelectAction
{
    function __construct()
    {
        parent::__construct(CompraTarjeta::class);
    }

    public function requestKey()
    {
        return 'GastosTarjetas.Pendientes';
    }

    protected function setFilterClass()
    {
        return \App\ActionFilters\GastoTarjetaFiltro::class;
    }

    protected function getQuery()
    {
        return $this->model
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('tipo', TiposCompraTarjeta::COMPRA)
                        ->where('estado', EstadosCompraTarjeta::ACTIVA)
                        ->where('cuotasPendientes', '>', 0);
                })->orWhere(function ($query) {
                    $query->where('tipo', TiposCompraTarjeta::DEBITO)
                        ->where('estado', EstadosCompraTarjeta::ACTIVA);
                });
            });
    }

    protected function setFieldSustitute()
    {
        return [
            'item'      => 'id',
            'categoria' => 'categoria_id',
            'cuota'     => 'cuotasPendientes',
            'importe'   => 'importeCuota'
        ];
    }

    protected function createRecord(&$modelData)
    {
        $record = new \stdClass();

        $record->id          = $modelData->id;
        $record->fecha       = $modelData->fecha_format;
        $record->categoria   = $modelData->descripcion_categoria;
        $record->descripcion = $modelData->descripcion;
        if ($modelData->tipo === TiposCompraTarjeta::COMPRA)
        {
            $record->cuota       = ($modelData->cuotas + 1) - $modelData->cuotasPendientes . ' de ' . $modelData->cuotas;
            $record->pendientes  = $modelData->cuotasPendientes;
            $record->importe     = $modelData->importe_cuota_format;
            $record->importe_real= $modelData->importe_cuota_edit;
        }

        if ($modelData->tipo === TiposCompraTarjeta::DEBITO)
        {
            $record->cuota       = 'Debito';
            $record->pendientes  = 1;
            $record->importe     = Formatter::moneyArg(0);
            $record->importe_real= Formatter::decimalNumber(0);
            $detallePago = DetallePagoTarjeta::where('compra_id', $modelData->id)->orderByDesc('id')->first();
            if ($detallePago)
            {
                $record->importe     = $detallePago->importe_format;
                $record->importe_real= $detallePago->importe_edit;
            }
            
        }
        
        return $record;
    }
}