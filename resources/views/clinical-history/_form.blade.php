@php
    $historial = $historial ?? null;
@endphp

<div class="row g-3">

    <div class="col-md-4">
        <label class="form-label">Peso (kg)</label>
        <input type="number" step="0.01" min="0"
               name="weight" class="form-control"
               value="{{ old('weight', $historial?->weight) }}">
        @error('weight') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Alergias</label>
        <textarea name="allergies" class="form-control" rows="2">{{ old('allergies', $historial?->allergies) }}</textarea>
        @error('allergies') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Enfermedades o condiciones médicas</label>
        <textarea name="medical_conditions" class="form-control" rows="3">{{ old('medical_conditions', $historial?->medical_conditions) }}</textarea>
        @error('medical_conditions') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Vacunación</label>
        <textarea name="vaccinations" class="form-control" rows="3">{{ old('vaccinations', $historial?->vaccinations) }}</textarea>
        @error('vaccinations') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="sterilized" value="1"
                   class="form-check-input" id="sterilized"
                   @checked(old('sterilized', $historial?->sterilized ?? false))>
            <label class="form-check-label" for="sterilized">
                La mascota está esterilizada
            </label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">Observaciones veterinarias</label>
        <textarea name="observations" class="form-control" rows="4">{{ old('observations', $historial?->observations) }}</textarea>
        @error('observations') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

</div>

@if($errors->any())
    <div class="alert alert-danger mt-3">
        Revisa los campos. Hay información incorrecta o incompleta.
    </div>
@endif

<div class="my-3"></div>
