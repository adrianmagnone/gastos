@extends($layout)

@section('CustomTittle', $pageTittle)

@section ('CustomBody')
    <x-form.hide field="id" :value="$entity->id" />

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

@section('Bundles')
<x-bundle src="wraps" />
@endsection

@section('PageJs')
<script type="text/javascript">
    init = function($) {
        let fecha       = new wrapCalendar('fecha'),
            importe     = new wrapMoney("#importe", null),
            periodo     = new wrapCalendar('periodo');
    }
</script>
@endsection