<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use Illuminate\Http\Request;

class AprendizController extends Controller
{
    public function index()
    {
        $aprendices = Aprendiz::all();
        return view('aprendices.index', compact('aprendices'));
    }

    public function create()
    {
        return view('aprendices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'correo' => 'required|email|unique:aprendices',
            'telefono' => 'nullable',
            'ficha' => 'required'
        ]);

        Aprendiz::create($request->all());

        return redirect()->route('aprendices.index')
                         ->with('success', 'Aprendiz creado.');
    }
}