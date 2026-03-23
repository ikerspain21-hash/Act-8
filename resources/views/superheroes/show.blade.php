@extends('layouts.app')

@section('title', $superhero->hero_name)

@section('content')
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <div class="hero-card card p-3">
                <img src="{{ $superhero->photo_url }}" alt="{{ $superhero->hero_name }}" class="hero-image">
            </div>
        </div>
        <div class="col-lg-7">
            <div class="content-card card">
                <div class="card-body p-4 p-lg-5">
                    <span class="badge bg-dark-subtle text-dark mb-3">Ficha completa</span>
                    <h1 class="display-6 fw-bold">{{ $superhero->hero_name }}</h1>
                    <p class="fs-5 text-muted mb-4">Identidad real: {{ $superhero->real_name }}</p>

                    <h2 class="h5">Información adicional</h2>
                    <p class="mb-4">{{ $superhero->additional_info ?: 'Sin información adicional registrada.' }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('superheroes.edit', $superhero) }}" class="btn btn-warning">Editar</a>
                        <a href="{{ route('superheroes.index') }}" class="btn btn-outline-secondary">Volver al listado</a>
                        <form action="{{ route('superheroes.destroy', $superhero) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este registro?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
