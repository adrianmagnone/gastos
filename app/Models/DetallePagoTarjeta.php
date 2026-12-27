<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

use App\Helpers\DateHelper as MiDate;
use App\Helpers\Formatter;

class DetallePagoTarjeta extends Model
{
    protected $table = "detalle_pagos_tarjetas";

    protected $fillable = [
        'pago_id',
        'compra_id',
        'importe',
        'cantidad'
    ];

    public function compra() : \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\CompraTarjeta::class, 'compra_id');
    }

    public function pago() : \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\PagoTarjeta::class, 'pago_id');
    }

    public function importeFormat(): Attribute
    {
        return Attribute::make(
            get: fn () => Formatter::moneyArg($this->importe)
        );
    }

    public function importeEdit(): Attribute
    {
        return Attribute::make(
            get: fn () => Formatter::decimalNumber($this->importe)
        );
    }

    public function compraDescripcion(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->compra->descripcion ?? ''
        );
    }

    public function compraCategoria(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->compra->descripcion_categoria ?? ''
        );
    }

    public function pagoFecha(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->pago->fechaPagoFormat ?? ''
        );
    }

    public function pagoPeriodo(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->pago->periodoFormat ?? ''
        );
    }

    public function categoriaId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->compra->categoria_id ?? null
        );
    }
}