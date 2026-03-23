@extends('layouts.app')

@section('title', 'Listado de superheroes')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="display-6 fw-bold mb-1">Registro de superheroes</h1>
            <p class="text-muted mb-0">Administra altas, consultas, cambios y bajas de tus personajes.</p>
        </div>
        <a href="{{ route('superheroes.create') }}" class="btn btn-dark">Registrar superhéroe</a>
    </div>

    <div class="content-card card">
        <div class="card-body p-0">
            @if($superheroes->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Foto</th>
                                <th>Nombre real</th>
                                <th>Alias</th>
                                <th>Descripción</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($superheroes as $superhero)
                                <tr>
                                    <td class="ps-4"><img src="{{ $superhero->photo_url }}" alt="{{ $superhero->hero_name }}"></td>
                                    <td>{{ $superhero->real_name }}</td>
                                    <td class="fw-semibold">{{ $superhero->hero_name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($superhero->additional_info, 80) }}</td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('superheroes.show', $superhero) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                            <a href="{{ route('superheroes.edit', $superhero) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                            <form action="{{ route('superheroes.destroy', $superhero) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este registro?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $superheroes->links() }}
                </div>
            @else
                <div class="p-5 text-center">
                    <h2 class="h4">No hay superheroes registrados</h2>
                    <p class="text-muted">Empieza registrando tu primer personaje.</p>
                    <a href="{{ route('superheroes.create') }}" class="btn btn-primary">Crear registro</a>
                </div>
            @endif
        </div>
    </div>
@endsection
