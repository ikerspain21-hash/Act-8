<?php

namespace App\Http\Controllers;

use App\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    protected function validateData(Request $request)
    {
        return $request->validate([
            'real_name' => 'required|string|max:255',
            'hero_name' => 'required|string|max:255',
            'photo_url' => 'required|url|max:2048',
            'additional_info' => 'nullable|string',
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $superheroes = Superhero::orderBy('hero_name')->paginate(8);

        return view('superheroes.index', compact('superheroes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('superheroes.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Superhero::create($this->validateData($request));

        return redirect()
            ->route('superheroes.index')
            ->with('status', 'Superheroe registrado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Superhero  $superhero
     * @return \Illuminate\Http\Response
     */
    public function show(Superhero $superhero)
    {
        return view('superheroes.show', compact('superhero'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Superhero  $superhero
     * @return \Illuminate\Http\Response
     */
    public function edit(Superhero $superhero)
    {
        return view('superheroes.edit', compact('superhero'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Superhero  $superhero
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Superhero $superhero)
    {
        $superhero->update($this->validateData($request));

        return redirect()
            ->route('superheroes.show', $superhero)
            ->with('status', 'Superheroe actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Superhero  $superhero
     * @return \Illuminate\Http\Response
     */
    public function destroy(Superhero $superhero)
    {
        $superhero->delete();

        return redirect()
            ->route('superheroes.index')
            ->with('status', 'Superheroe eliminado correctamente.');
    }
}
