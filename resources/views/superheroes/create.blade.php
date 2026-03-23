@extends('layouts.app')

@section('title', 'Registrar superhéroe')

@section('content')
    <div class="content-card card">
        <div class="card-body p-4 p-lg-5">
            <h1 class="h2 mb-3">Registrar nuevo superhéroe</h1>
            <p class="text-muted mb-4">Captura el nombre real, alias, fotografía y una breve descripción.</p>

            <form action="{{ route('superheroes.store') }}" method="POST">
                @include('superheroes._form', ['buttonText' => 'Guardar superhéroe'])
            </form>
        </div>
    </div>
@endsection
