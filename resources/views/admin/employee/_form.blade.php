@php($employee = $employee ?? null)

<div class="card-body mt-3">
    <div class="form-group row">
        <label for="name" class="col-sm-2 col-form-label">Név *</label>
        <div class="col-sm-10">
            <input name="name" id="name" class="form-control" maxlength="100" required
                value="{{ old('name', $employee?->name) }}" placeholder="Pl. Kovács János">
        </div>
    </div>

    <div class="form-group row">
        <label for="position" class="col-sm-2 col-form-label">Beosztás</label>
        <div class="col-sm-10">
            <input name="position" id="position" class="form-control" maxlength="100"
                value="{{ old('position', $employee?->position) }}" placeholder="Pl. Értékesítő">
        </div>
    </div>

    <div class="form-group row">
        <label for="phone" class="col-sm-2 col-form-label">Telefon</label>
        <div class="col-sm-10">
            <input name="phone" id="phone" class="form-control" maxlength="50"
                value="{{ old('phone', $employee?->phone) }}" placeholder="+36 30 123 4567">
        </div>
    </div>

    <div class="form-group row">
        <label for="email" class="col-sm-2 col-form-label">Email</label>
        <div class="col-sm-10">
            <input type="email" name="email" id="email" class="form-control" maxlength="100"
                value="{{ old('email', $employee?->email) }}" placeholder="nev@example.com">
        </div>
    </div>

    <div class="form-group row">
        <label for="photo" class="col-sm-2 col-form-label">Fotó</label>
        <div class="col-sm-10">
            @if ($employee?->photo)
                <div class="mb-2">
                    <img src="{{ asset($employee->photo) }}" alt="{{ $employee->name }}"
                        style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%;">
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" name="remove_photo" id="remove_photo" value="1">
                    <label class="form-check-label" for="remove_photo">Fotó törlése</label>
                </div>
            @endif
            <input type="file" name="photo" id="photo" class="form-control-file" accept="image/*">
            <small class="text-muted">JPG / PNG / WEBP, max. 4 MB. Ajánlott: négyzetes kép.</small>
        </div>
    </div>

    <div class="form-group row">
        <label for="sort_order" class="col-sm-2 col-form-label">Sorrend</label>
        <div class="col-sm-10">
            <input type="number" name="sort_order" id="sort_order" class="form-control" min="0" max="9999"
                value="{{ old('sort_order', $employee?->sort_order ?? 0) }}">
            <small class="text-muted">Kisebb szám = előrébb jelenik meg.</small>
        </div>
    </div>

    <div class="form-group row">
        <div class="col-sm-10 offset-sm-2">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                    {{ old('is_active', $employee?->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Látható az oldalon</label>
            </div>
        </div>
    </div>
</div>
