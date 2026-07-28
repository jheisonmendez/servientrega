<?php

namespace App\Http\Controllers;

use App\Models\Trukers;
use App\Models\User;
use App\Models\Trucks;

class OperacionesController extends Controller
{
    public function paquetesPorCamionero()
    {
        $trukers = Trukers::with(['pakages.province', 'truck'])->get();
        return response()->json($trukers);
    }

    public function usuariosConPaquetes()
    {
        $users = User::with('pakages')->get();
        return response()->json($users);
    }

    public function camionesConCamionero()
    {
        $trucks = Trucks::with('truker')->get();
        return response()->json($trucks);
    }
}
