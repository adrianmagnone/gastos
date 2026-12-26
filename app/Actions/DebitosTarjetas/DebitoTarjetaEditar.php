<?php

namespace App\Actions\DebitosTarjetas;

use App\Helpers\DateHelper as MiDate;
use Aiglos\Lba\Actions\EditAction;
use App\Models\CompraTarjeta;
use App\Models\DetallePagoTarjeta;

class DebitoTarjetaEditar extends EditAction
{
    function __construct()
    {
        $this->model = CompraTarjeta::class;

        $this->urlList    = route('debitos_tarjetas');
        $this->urlSave    = route('debito_tarjeta.guardar');
        $this->urlDelete  = route('debito_tarjeta.borrar');

        $this->editView   = 'debitos_tarjetas.edit';
        $this->deleteView = 'debitos_tarjetas.edit';

        $this->updatedMessage = 'El Debito con Tarjeta de Credito se ha editado correctamente!';
        $this->deletedMessage = 'El Debito con Tarjeta de Credito se ha eliminado correctamente!';
    }

    public function runForDelete($id, $request = null)
    {
        $count = DetallePagoTarjeta::where('compra_id', $id)->count();

        if ($count > 0)
        {
            return redirect()->route('debito_tarjeta.init_cancelar', ['id' => $id]);
        }

        return parent::runForDelete($id, $request);
    }

    protected function _createModel()
    {
        $hoy = MiDate::object();

        if ($hoy->day < 23)
            $periodo = MiDate::object('first day of next month');
        else
            $periodo = MiDate::object('first day of +2 month');

        $compra = new $this->model;
        $compra->periodoInicial = $periodo->format('Y-m-d');

        return $compra;
    }

    protected function aditionalDataForEdit(&$entidad = null)
    {
        return [
            'listaTarjetas'   => \App\Models\Tarjeta::activas(),
            'listaCategorias' => \App\Models\Categoria::paraEgresos()
        ];
    }

    public function rules(): array
    {
        return [
            'tarjeta_id'      => ['numeric', 'integer', 'required', 'exists:tarjetas,id'],
            'categoria_id'    => ['numeric', 'integer', 'required', 'exists:categorias,id'],
            'fecha'           => ['required', 'date_format:d/m/Y'],
            'descripcion'     => ['required', 'string'],
            'periodoInicial'  => ['required', 'date_format:d/m/Y']
        ];
    }

	public function getRecord() : array
	{
        $record = [
            'tarjeta_id'      => $this->tarjeta_id,
            'categoria_id'    => $this->categoria_id,
            'fecha'           => MiDate::fromFormatTo('d/m/Y', $this->fecha, 'Y-m-d'),
            'descripcion'     => $this->descripcion,
            'total'           => 0,
            'cuotas'          => 0,
            'importeCuota'    => 0,
            'cuotasPendientes'=> 0,
            'periodoInicial'  => MiDate::fromFormatTo('d/m/Y', $this->periodoInicial, 'Y-m-d'),
            'estado'          => \App\Enums\EstadosCompraTarjeta::ACTIVA,
            'tipo'            => \App\Enums\TiposCompraTarjeta::DEBITO,
        ];

        return $record;
	}
}