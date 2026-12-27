@extends($layout)

@section('CustomTittle', $pageTittle)

@section ('CustomBody')
    <x-form.hide field="id" :value="$entity->id" />

    <div class="row">
        <x-form.date col="2" field="fecha" id="fecha" label="Fecha" :value="$entity->fecha_format" :$action />

        <x-form.text col="4" label="Tarjeta" field="tarjeta" :value="$entity->descripcionTarjeta" :$action />
    </div>

    <div class="row">
        <x-form.text col="2" label="Categoria" field="categoria_id" :value="$entity->descripcionCategoria" :$action />
        
        <x-form.text col="4" label="Descripción" field="descripcion" :value="$entity->descripcion" :$action />
    </div>

    <div class="row">
        <x-form.text col="2" field="periodoInicial" id="periodo" label="Periodo Inicial" :value="$entity->periodo_format" :$action />
    </div>

    <div class="row">
        <x-form.text col="6" label="Motivo Cancelacion" field="motivoCancelacion" :value="$entity->motivoCancelacion" action="1" />
    </div>
@endsection

@section('CustomFooter')
    <x-form.submit text="Guardar" :returnUrl="$returnUrl" :deleteText="$deleteText" :$action />
@endsection


