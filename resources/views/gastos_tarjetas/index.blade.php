@extends('layouts.list')

@section('PageTittle', 'Gastos Tarjetas')
@section('ListPreTittle', 'Consulta')
@section('ListTittle', 'Gastos Tarjetas')

@section('ListActions')
<a href="{{ route('resumen_tarjetas') }}" class="btn btn-default d-none d-sm-inline-block">
    <i class="icon ti ti-credit-card-filled"></i>
    Resumen
</a>
<x-list.button-excel  url="{{ url('gastos_tarjetas/excel') }}" text="Exportar Excel"/>
<x-list.button-add url="{{ url('gasto_tarjeta/nueva') }}" text="Agregar Nuevo"/>
@endsection

@section('ListFilters')
	<div class="row w-100">
		<x-form.select mb="1" col="2" label="Tarjeta" field="tarjeta" id="tarjeta" value="" :options="$listaTarjetas" fieldValue="id" fieldText="nombre"  blankText="Todas las Tarjetas"/>

		<x-form.select-by-state mb="1" col="2" id="estado" label="Estado" field="estado" texts="Todos|Adeudados|Pagados"  value="S" />
	</div>
@endsection

@section('ListBody')
<x-list.table columns="Fecha|Descripción|Categoria|Total|Importe Cuota|Cuotas|Pendientes" acciones="3" :id="false"/>
@endsection

@section('ListBundles')
	<x-bundle src="wraps" />
@endsection

@section('PageJs')
<script type="text/javascript">
    init = function($) {
		let $tabla         = new OwnDatatable("#grid"),
			selectTarjeta  = new wrapSelect("#tarjeta",  () => $tabla.reload()),
			selectEstado   = new wrapSelect("#estado",   () => $tabla.reload());

		$tabla.init({
			ajaxUrl: "{{ asset('gastos_tarjetas_data') }}",
			editUrl: "{{ asset('gasto_tarjeta/editar') }}",
			deleteUrl: "{{ asset('gasto_tarjeta/borrar') }}",
			columns: "fecha|descripcion~f|categoria|total|importe_cuota~f|cuotas|pendientes|consulta~f|edit~f|delete~f",
			columnDefs: [
				{ data: "cuotas",         className: "text-center" },
				{ data: "importe_cuota",  className: "text-end text-nowrap font-monospace fw-medium"    },
				{ data: "total",          className: "text-end text-nowrap font-monospace fw-medium"    },
				{ 
				  data: "consulta",
				  render: ( data, type, row, meta ) => renderTableCell.urlIconOrBlank({ condicion: true, icono: 'contract', titulo: 'Consultar', url: `gasto_tarjeta/consultar/${row.id}` })
				},
				{
    				data: "pendientes",
    				render: function( data, type, row, meta ) {
						if (row.pendientes > 0) 
						{
							let miPorc     = (row.cuotas* 100) / 12,
							    porcDeuda  = (miPorc * row.pendientes) / row.cuotas,
								porcPagado = miPorc - porcDeuda;

							return `${row.pendientes} de ${row.cuotas}
								<div class="progress-stacked">
									<div class="progress" style="width: ${porcDeuda}%">
										<div class="progress-bar bg-danger"></div>
									</div>
									<div class="progress" style="width: ${porcPagado}%">
										<div class="progress-bar bg-success"></div>
									</div>
								</div>`
						}
						return ''
					} 
  				}
			],
			createdRow: function( row, data, dataIndex ) {
    			if ( data.pendientes == 0 ) 
      				$(row).addClass( 'text-muted' );
  			},
			stateSave: [
                { key: "tarjeta",       control: selectTarjeta       },
				{ key: "estado",        control: selectEstado        }
			],
		});
	}
</script>
@endsection