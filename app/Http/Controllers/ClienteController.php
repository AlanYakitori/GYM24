<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::all();

        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Cliente::create([
            'nombre' => $request->nombre,
            'fechaRegistro' => now(),
            'tipoSuscripcion' => $request->tipoSuscripcion,
            'fechaUltimoPago' => $request->fechaUltimoPago,
            'fechaTermino' => $request->fechaTermino
        ]);

        return redirect()->route('clientes.create');
    }

    /**
     * Display the specified resource.
     */
    
    public function show(Cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required',
            'fechaRegistro' => 'required',
            'tipoSuscripcion' => 'required',
            'fechaUltimoPago' => 'required',
            'fechaTermino' => 'required'
        ]);

        $cliente->update($request->all());

        return redirect()->route('clientes.index')->with('success', 'Registro actualizado');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado');
    }

    
}