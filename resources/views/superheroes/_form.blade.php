@csrf

<div class="row g-4">
    <div class="col-md-6">
        <label for="real_name" class="form-label">Nombre real</label>
        <input type="text" class="form-control @error('real_name') is-invalid @enderror" id="real_name" name="real_name" value="{{ old('real_name', $superhero->real_name ?? '') }}" required>
        @error('real_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="hero_name" class="form-label">Nombre de superhéroe</label>
        <input type="text" class="form-control @error('hero_name') is-invalid @enderror" id="hero_name" name="hero_name" value="{{ old('hero_name', $superhero->hero_name ?? '') }}" required>
        @error('hero_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="photo_url" class="form-label">URL de la foto</label>
        <input type="url" class="form-control @error('photo_url') is-invalid @enderror" id="photo_url" name="photo_url" value="{{ old('photo_url', $superhero->photo_url ?? '') }}" placeholder="https://ejemplo.com/foto.jpg" required>
        @error('photo_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="additional_info" class="form-label">Información adicional</label>
        <textarea class="form-control @error('additional_info') is-invalid @enderror" id="additional_info" name="additional_info" rows="5">{{ old('additional_info', $superhero->additional_info ?? '') }}</textarea>
        @error('additional_info')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $buttonText }}</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
