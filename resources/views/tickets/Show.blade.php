@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Detalle del Ticket</h2>

    <div class="card p-3">
        <h4>{{ $ticket->titulo }}</h4>
        <p>{{ $ticket->descripcion }}</p>

        <p><strong>Categoría:</strong> {{ $ticket->categoria }}</p>
        <p><strong>Prioridad:</strong> {{ $ticket->prioridad }}</p>
        <p><strong>Estado:</strong> {{ $ticket->estado }}</p>
    </div>

    <a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-3">
        Volver
    </a>
</div>
<div class="mt-3">
    <form action="{{ route('tickets.estado', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <button name="estado" value="en proceso" class="btn btn-primary">En proceso</button>
        <button name="estado" value="resuelto" class="btn btn-success">Resuelto</button>
        <button name="estado" value="cerrado" class="btn btn-dark">Cerrar</button>
    </form>
</div>
<form action="{{ route('tickets.asignar', $ticket) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="tecnico_id" class="form-control">
        @foreach(\App\Models\User::where('role','tecnico')->get() as $tec)
            <option value="{{ $tec->id }}">{{ $tec->name }}</option>
        @endforeach
    </select>

    <button class="btn btn-warning mt-2">Asignar Técnico</button>
</form>
@endsection
