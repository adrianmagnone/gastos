<?php

namespace App\Enums;

enum TiposMovimiento : int
{
    case INGRESO = 1;
    case GASTO   = 2;
    case IGNORAR = 3;

    public function label() : string
    {
        return match($this) {
            self::INGRESO => 'Ingreso',
            self::GASTO   => 'Gasto',
            self::IGNORAR => 'Ignorar'
        };
    }

    public static function toArray() : array
    {
        return [
            1 => self::INGRESO->label(),
            2 => self::GASTO->label(),
            3 => self::IGNORAR->label()
        ];
    }
}