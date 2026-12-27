@extends('layouts.form')

@section('PageTittle', 'Editar Fondo')
@section('CustomPreTittle', ($entity->id) ? 'Editar' : 'Agregar')
@section('CustomTittle', 'Fondo')

@section ('CustomBody')
    <x-form.hide field="id" :value="$entity->id" />

    <x-form.text col="6" field="nombre" label="Nombre" :value="$entity->nombre" autofocus="true"/>

    <x-form.toggle col="3" field="estado" text="Activo" :value="$entity->estado" classes="mt-3"/>
@endsection

@section('CustomFooter')
    <x-form.submit text="Guardar" :returnUrl="$returnUrl" />
@endsection

