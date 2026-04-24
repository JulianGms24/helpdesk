@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Editar Ticket</h2>

    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" value="{{ $ticket->titulo }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $ticket->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label>Categoría</label>
            <input type="text" name="categoria" value="{{ $ticket->categoria }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Prioridad</label>
            <select name="prioridad" class="form-control">
                <option value="alta" {{ $ticket->prioridad == 'alta' ? 'selected' : '' }}>Alta</option>
                <option value="media" {{ $ticket->prioridad == 'media' ? 'selected' : '' }}>Media</option>
                <option value="baja" {{ $ticket->prioridad == 'baja' ? 'selected' : '' }}>Baja</option>
            </select>
        </div>

        <button class="btn btn-success">Actualizar</button>
    </form>
</div>

@endsection