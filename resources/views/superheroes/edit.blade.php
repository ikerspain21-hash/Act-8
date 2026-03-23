@extends('layouts.app')

@section('title', 'Editar superhéroe')

@section('content')
    <div class="content-card card">
        <div class="card-body p-4 p-lg-5">
            <h1 class="h2 mb-3">Editar superhéroe</h1>
            <p class="text-muted mb-4">Actualiza la información del registro seleccionado.</p>

            <form action="{{ route('superheroes.update', $superhero) }}" method="POST">
                @method('PUT')
                @include('superheroes._form', ['buttonText' => 'Actualizar superhéroe'])
            </form>
        </div>
    </div>
@endsection
