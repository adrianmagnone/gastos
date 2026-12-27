@extends('layouts.form')

@section('PageTittle', 'Editar Concepto')
@section('CustomTittle', 'Editar Concepto')

@section ('CustomBody')
    <x-form.hide field="id" :value="$entity->id" />

    <x-form.text col="6" field="nombre" label="Nombre" :value="$entity->nombre" />

@endsection

@section('CustomFooter')
    <x-form.submit text="Guardar" :returnUrl="$returnUrl" />
@endsection