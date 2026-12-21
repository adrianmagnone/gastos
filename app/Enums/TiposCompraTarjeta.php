<?php

namespace App\Enums;

enum TiposCompraTarjeta : int
{
    case COMPRA = 1;
    case DEBITO = 2;

    public function label() : string
    {
        return match($this) {
            self::COMPRA => 'Compra',
            self::DEBITO   => 'Débito',
        };
    }

    public function esDebito() : bool
    {
        return $this === self::DEBITO;
    }    

    public static function toArray() : array
    {
        return [
            1 => self::COMPRA->label(),
            2 => self::DEBITO->label()
        ];
    }
}