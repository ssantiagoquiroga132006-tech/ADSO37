<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $datos = Categoria::all();

        return view('categorias.index', compact('datos'));
    }
}