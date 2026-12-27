@extends('layouts.list')

@section('PageTittle', 'Movimientos')
@section('ListPreTittle', 'Consulta')
@section('ListTittle', 'Ingresos - Gastos')

@section('ListActions')
<x-list.button-file  url="{{ url('movimientos/importar_ingresos') }}" text="Ingresos"/>
<x-list.button-file  url="{{ url('movimientos/importar_egresos') }}" text="Egresos"/>
<a href="{{ route('movimientos_mensuales') }}" class="btn btn-default d-none d-sm-inline-block">
    <i class="icon ti ti-report-money"></i>
    Resumen Mensual
</a>
<x-list.button-excel  url="{{ url('movimientos/excel') }}" text="Exportar Excel"/>
<x-list.button-add url="{{ url('movimiento/nuevo') }}" text="Agregar Nuevo"/>
@endsection

@section('ListFilters')
	<div class="row w-100">
		<x-form.select mb="1" col="2" label="Tipo" field="tipo" id="tipo" value="" :options="$listaTipos" blankText="Todos"/>

		<x-form.select mb="1" col="2" label="Categoria" field="categoria" id="categoria" value="" :options="$listaCategorias" blankText="Todas" fieldValue="id" fieldText="nombre"/>

		<x-list.from-to-date mb="1" col="3" field="fecha" label="Fecha" :value="$fechaInicial" />
	</div>
@endsection

@section('ListBody')
<x-list.table :$columns acciones="2" :id="false"/>
@endsection

@section('ListBundles')
	<x-bundle src="wraps" />
@endsection

@section('PageJs')
<script type="text/javascript">
    init = function($) {
		const $tabla          = new OwnDatatable("#grid"),
			  selectTipo      = new wrapSelect("#tipo",         () => $tabla.reload()),
			  selectCategoria = new wrapSelect("#categoria",    () => $tabla.reload()),
			  fechaDesde      = new wrapCalendar("fecha_desde", () => $tabla.reload()),
			  fechaHasta      = new wrapCalendar("fecha_hasta", () => $tabla.reload());

		$tabla.init({
			ajaxUrl: "{{ asset('movimientos_data') }}",
			editUrl: "{{ asset('movimiento/editar') }}",
			deleteUrl: "{{ asset('movimiento/borrar') }}",
			columns: "{{ $columnsData }}",
			order: [[0, 'desc']],
			columnDefs: [
				{ data: "tipo",        className: "text-center" },
				{ data: "importe",     className: "text-end text-nowrap font-monospace fw-medium"    },
				{
    				data: "tipo",
    				render: function ( data, type, row, meta ) {
                        if (row.tipo == 1)
                            return '<span class="text-success" title="Ingreso"><i class="icon ti ti-cash"></i></span>';
                        if (row.tipo == 2)
                            return '<span class="text-danger" title="Gasto"><i class="icon ti ti-cash-off"></i></span>';
						if (row.tipo == 3)
                            return '<span class="text-secondary" title="Ignorar"><i class="icon ti ti-cash-off"></i></span>';
						return '';
    				}
  				}
			],
			createdRow: function( row, data, dataIndex ) {
    			if ( data.tipo == 3 ) 
      				$(row).addClass( 'text-muted' );
  			},
			stateSave: [
                { key: "tipo",            control: selectTipo       },
				{ key: "categoria",       control: selectCategoria  },
				{ key: "fechaDesde",      control: fechaDesde,      parentKey: "fecha"       },
				{ key: "fechaHasta",      control: fechaHasta,      parentKey: "fecha"       },
			],
		});
	}
</script>
@endsection