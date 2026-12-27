<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Actions\DebitosTarjetas\DebitoTarjetaLista;
use App\Actions\DebitosTarjetas\DebitoTarjetaEditar;
use App\Actions\DebitosTarjetas\DebitoTarjetaCancelar;
use App\Actions\DebitosTarjetas\DebitoTarjetaConsultar;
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

    public function view(DebitoTarjetaConsultar $action, $id = null)
    {
        return $action->runForView($id);
    }

    public function create(DebitoTarjetaEditar $action)
    {
        return $action->runForCreate();
    }

    public function edit(DebitoTarjetaEditar $action, $id = null)
    {
        return $action->runForEdit($id);
    }

    public function store(Request $request, DebitoTarjetaEditar $action)
    {
        return $action->runForSave($request);
    }

    public function delete(DebitoTarjetaEditar $action, $id = null)
    {
        return $action->runForDelete($id);
    }

    public function saveDelete(Request $request, DebitoTarjetaEditar $action)
    {
        return $action->runForSaveDelete($request);
    }

    public function cancel(DebitoTarjetaCancelar $action, $id = null)
    {
        return $action->runForEdit($id);
    }

    public function saveCancel(Request $request, DebitoTarjetaCancelar $action)
    {
        return $action->runForSave($request);
    }
}
