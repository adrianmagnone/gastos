<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Actions\DebitosTarjetas\DebitoTarjetaLista;
//use App\Actions\DebitosTarjetas\GastoTarjetaEditar;
use App\Actions\DebitosTarjetas\DebitoTarjetaExcel;


class DebitosTarjetasController extends Controller
{
    public function index(DebitoTarjetaLista $action)
    {
        return $action->viewList();
    }

    public function getData(Request $request, DebitoTarjetaLista $action, $id = null)
    {
        return $action->run($request, $id);
    }

    public function toExcel(Request $request, DebitoTarjetaExcel $action)
    {
        return $action->runForExport($request);
    }

    // public function create(GastoTarjetaEditar $action)
    // {
    //     return $action->runForCreate();
    // }

    // public function edit(GastoTarjetaEditar $action, $id = null)
    // {
    //     return $action->runForEdit($id);
    // }

    // public function store(Request $request, GastoTarjetaEditar $action)
    // {
    //     return $action->runForSave($request);
    // }

    // public function delete(GastoTarjetaEditar $action, $id = null)
    // {
    //     return $action->runForDelete($id);
    // }

    // public function saveDelete(Request $request, GastoTarjetaEditar $action)
    // {
    //     return $action->runForSaveDelete($request);
    // }
}
