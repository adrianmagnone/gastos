@extends('layouts.list')

@section('PageTittle', 'Debitos Tarjetas')
@section('ListPreTittle', 'Consulta')
@section('ListTittle', 'Debitos/Suscripciones Tarjetas')

@section('ListActions')
<a href="{{ route('resumen_tarjetas') }}" class="btn btn-default d-none d-sm-inline-block">
    <i class="icon ti ti-credit-card-filled"></i>
    Resumen
</a>
<x-list.button-excel  url="{{ url('debitos_tarjetas/excel') }}" text="Exportar Excel"/>
<x-list.button-add url="{{ url('debito_tarjeta/nuevo') }}" text="Agregar Nuevo"/>
@endsection

@section('ListFilters')
	<div class="row w-100">
		<x-form.select mb="1" col="2" label="Tarjeta" field="tarjeta" id="tarjeta" value="" :options="$listaTarjetas" fieldValue="id" fieldText="nombre"  blankText="Todas las Tarjetas"/>

		<x-form.select mb="1" col="2" id="estado" label="Estado" field="estado" blankText="Todos" :options="$estadosDebitos" value="" />
	</div>
@endsection

@section('ListBody')
<x-list.table columns="Fecha|Descripción|Categoria|Estado" acciones="3" :id="false"/>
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
			ajaxUrl: "{{ asset('debitos_tarjetas_data') }}",
			editUrl: "{{ asset('debito_tarjeta/editar') }}",
			deleteUrl: "{{ asset('debito_tarjeta/borrar') }}",
			columns: "fecha|descripcion~f|categoria|estado~f|consulta~f|edit~f|delete~f",
			columnDefs: [
				{ 
				  data: "consulta",
				  render: ( data, type, row, meta ) => renderTableCell.urlIconOrBlank({ condicion: true, icono: 'contract', titulo: 'Consultar', url: `debito_tarjeta/consultar/${row.id}` })
				}
			],
			createdRow: function( row, data, dataIndex ) {
    			if ( data.cancelado == 1 ) 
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