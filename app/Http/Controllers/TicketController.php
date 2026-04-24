<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = \App\Models\Ticket::all();
    return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('tickets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'titulo' => 'required',
        'descripcion' => 'required',
        'categoria' => 'required',
        'prioridad' => 'required'
    ]);

    \App\Models\Ticket::create([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'categoria' => $request->categoria,
        'prioridad' => $request->prioridad,
        'estado' => 'pendiente',
        'user_id' => auth()->id()
    ]);

    return redirect()->route('tickets.index')->with('ok', 'Ticket creado');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
            return view('tickets.show', compact('ticket'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('tickets.edit', compact('ticket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $ticket->update($request->all());

    return redirect()->route('tickets.index')->with('ok', 'Ticket actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ticket->delete();

    return redirect()->route('tickets.index')->with('ok', 'Ticket eliminado');
    }

    public function cambiarEstado(Request $request, Ticket $ticket)
    {
    $ticket->estado = $request->estado;
    $ticket->save();

    return back()->with('ok', 'Estado actualizado');
    }
    public function asignarTecnico(Request $request, Ticket $ticket)
    {
        $ticket->tecnico_id = $request->tecnico_id;
        $ticket->save();

        return back()->with('ok', 'Técnico asignado');
    }
}
