<?php

namespace App\Enums;

enum EstadosCompraTarjeta : int
{
    case ACTIVA = 1;
    case CANCELADA = 0;

    public function label() : string
    {
        return match($this) {
            self::ACTIVA    => 'Activa',
            self::CANCELADA => 'Cancelada',
        };
    }

     public function estaCancelada() : bool
    {
        return $this === self::CANCELADA;
    }   

    public static function toArray() : array
    {
        return [
            1 => self::ACTIVA->label(),
            2 => self::CANCELADA->label()
        ];
    }
}