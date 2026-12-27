@extends('layouts.list')

@section('PageTittle', 'Pago de Tarjeta')
@section('ListPreTittle', 'Consultar')
@section('ListTittle', 'Pago de Tarjeta')

@section ('ListBody')

    <div class="row">
        <x-form.plain col="1" field="id" label="Id" :value="$entity->id" />

        <x-form.plain col="2" field="periodoPago" label="Periodo de Pago" :value="$entity->periodo_format" />

        <x-form.plain col="2" field="fechaPago" label="Fecha de Pago" :value="$entity->fecha_pago_format" />
        
        <x-form.plain col="3" label="Tarjeta" field="tarjeta_id" :value="$entity->descripcion_tarjeta" />
    </div>

    <div class="row">
        <div class="mb-3 col-8">
            <table class="table compact card-table w-100 table-hover dataTable no-footer">
                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th>Descripcion</th>
                        <th class="text-center">Importe</th>
                        <th class="text-center">Cuotas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entity->detalle as $detalle)
                    <tr>
                        <td>{{ $detalle->compra_categoria }}</td>
                        <td>{{ $detalle->compra_descripcion }}</td>
                        <td class="text-nowrap font-monospace fw-medium text-end">{{ $detalle->importe_format }}</td>    
                        <td class="text-center">{{ $detalle->cantidad }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <x-form.plain col="2" label="Total de Seguros" field="totalSeguros" :value="$entity->total_seguros_format" class="text-end"/>

        <x-form.plain col="2" label="Total de Cuotas"  field="totalCuotas"  :value="$entity->total_cuotas_format" class="text-end"/>

        <x-form.plain col="2" label="Total Gastos"  field="totalGastos"  :value="$entity->total_gastos_format" class="text-end"/>

        <x-form.plain col="2" field="totalPagado" label="Importe Pagado" :value="$entity->total_pagado_format" class="text-end"/>
    </div>

    @if (! $entity->pasadoGasto)
    <a class="btn btn-primary" href="{{ url('pago_tarjeta/pasar/' . $entity->id ) }}">Pasar a Gastos</a>
    @endif
    
@endsection




