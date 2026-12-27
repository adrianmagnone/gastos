@extends('layouts.form')

@section('PageTittle', 'Actualizar Resumen Anual')
@section('CustomTittle', 'Actualizar Resumen Anual')

@section ('CustomBody')

    <div class="row">
        <x-form.text col="2" label="Año" field="year" :value="$year" type="number"/>
    </div>
@endsection

@section('CustomFooter')
    <x-form.submit text="Actualizar Resumen" returnUrl="{{ route('movimientos_anuales') }}" />
@endsection
