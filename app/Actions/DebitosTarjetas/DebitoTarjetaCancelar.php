<?php

namespace App\Actions\DebitosTarjetas;

use App\Helpers\DateHelper as MiDate;
use Aiglos\Lba\Actions\EditAction;
use App\Models\CompraTarjeta;

class DebitoTarjetaCancelar extends EditAction
{
    function __construct()
    {
        $this->model = CompraTarjeta::class;

        $this->urlList    = route('debitos_tarjetas');
        $this->urlSave    = route('debito_tarjeta.cancelar');
        $this->urlDelete  = route('debito_tarjeta.cancelar');

        $this->editView   = 'debitos_tarjetas.cancel';
        $this->deleteView = 'debitos_tarjetas.cancel';

        $this->updatedMessage = 'El Debito con Tarjeta de Credito se ha cancelado correctamente!';
        $this->deletedMessage = 'El Debito con Tarjeta de Credito se ha cancelado correctamente!';
    }

    public function runForEdit($id, $request = null)
    {
        $this->currentAction = self::ELIMINANDO;
        $entidad = $this->model::findOrFail($id);

        if (! $this->checkPermission($entidad)) 
            abort(403);

        $this->validateMyUpdate($entidad);

        $data['deleteText']     = 'Cancelar Débito/Suscripción';
        $data['layout']         = 'layouts.form';
        $data['action']         = $this->currentAction;
        $data['actionImportes'] = $this->currentAction;
        $data['entity']         = $entidad;
        $data['saveUrl']        = $this->urlSave;        
        $data['returnUrl']      = $this->urlList;
        $data['pageTittle']     = 'Cancelar Débito/Suscripción de Tarjeta de Crédito';

        return view($this->editView, $data);
    }

    public function rules(): array
    {
        return [
            'motivoCancelacion'  => ['required', 'string']
        ];
    }

	public function getRecord() : array
	{
        $record = [
            'estado'            => \App\Enums\EstadosCompraTarjeta::CANCELADA,
            'motivoCancelacion' => $this->motivoCancelacion,
            'fechaCancelacion'  => MiDate::today() 
        ];

        return $record;
	}
}