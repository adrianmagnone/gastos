@extends($layout)

@section('CustomTittle', $pageTittle)

@section ('CustomBody')
    <x-form.hide field="id" :value="$entity->id" />

    @if($entity->estaCancelado())
        <x-form.sep tittle="El Debito esta CANCELADO" text-color="text-danger"/>

        <div class="row">
            <x-form.plain col="4" field="fechaCancelacion" label="Fecha Cancelación" :value="$entity->fechaCancelacionFormat" class="bg-red-lt"/>

            <x-form.plain col="8" field="motivoCancelacion" label="Motivo Cancelación" :value="$entity->motivoCancelacion" class="bg-red-lt" />
        </div>
    @endif

    <div class="row">
        <x-form.date col="2" field="fecha" id="fecha" label="Fecha" :value="$entity->fecha_format" :$action />

        <x-form.text col="4" label="Tarjeta" field="tarjeta_id" id="tarjeta" :value="$entity->descripcion_tarjeta" :$action />
    </div>

    <div class="row">
        <x-form.text col="3" label="Categoria" field="categoria_id" id="categoria" :value="$entity->descripcion_categoria" :$action />
        
        <x-form.text col="3" label="Descripción" field="descripcion" :value="$entity->descripcion" :$action />
    </div>

    <div class="row">
        <x-form.money col="2" field="total" label="Importe" id="importe" :value="$entity->total_edit" :$action />

        <x-form.text col="1" label="Cuotas" field="cuotas" :value="$entity->cuotas" :$action />

        <x-form.text col="1" label="Restantes" field="restantes" :value="$entity->cuotasPendientes" :$action />

        <x-form.date col="2" field="periodoInicial" id="periodo" label="Periodo Inicial" :value="$entity->periodo_format" :$action />
    </div>

    <div class="row">
        <div class="col-6">
            <x-form.sep tittle="Detalle de Pagos" />

            <table class="table compact card-table table-hover dataTable no-footer" id="tablePagos" >
                <thead>
                    <tr>
                        <th>Fecha Pago</th>
                        <th>Periodo</th>
                        <th class="text-center">Importe</th>
                        <th class="text-center">Cuotas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detallePagos as $detalle)
                    <tr>
                        <td>{{ $detalle->pago_fecha }}</td>
                        <td>{{ $detalle->pago_periodo }}</td>
                        <td class="text-end">{{ $detalle->importe_format }}</td>    
                        <td class="text-center">{{ $detalle->cantidad }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('CustomFooter')
    <x-form.submit text="Guardar" :returnUrl="$returnUrl" :$action />
@endsection

