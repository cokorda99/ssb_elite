<div class="content-card form-card">
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Kelompok *</label><input name="name" class="form-control"
                value="{{ old('name', $ageGroup->name ?? '') }}" placeholder="Contoh: U-10" required></div>
        <div class="col-md-3"><label class="form-label">Usia Minimum *</label><input type="number" name="min_age"
                class="form-control" min="0" max="25" value="{{ old('min_age', $ageGroup->min_age ?? '') }}" required>
        </div>
        <div class="col-md-3"><label class="form-label">Usia Maksimum *</label><input type="number" name="max_age"
                class="form-control" min="0" max="25" value="{{ old('max_age', $ageGroup->max_age ?? '') }}" required>
        </div>
        <div class="col-md-6"><label class="form-label">Status</label><select name="is_active" class="form-select">
                <option value="1" @selected(old('is_active', $ageGroup->is_active ?? true))>Aktif</option>
                <option value="0" @selected(!old('is_active', $ageGroup->is_active ?? true))>Nonaktif</option>
            </select></div>
        <div class="col-12"><label class="form-label">Keterangan</label><textarea name="description"
                class="form-control" rows="3">{{ old('description', $ageGroup->description ?? '') }}</textarea></div>
        <div class="col-12">
            <div class="alert alert-info mb-0"><i class="fa fa-circle-info me-2"></i>Nominal SPP tidak diatur di
                kelompok usia. Admin mengisi SPP secara individual pada formulir masing-masing siswa.</div>
        </div>
    </div>
    <div class="form-actions"><a href="{{ route('kelompok-usia.index') }}" class="btn btn-light">Batal</a><button
            class="btn btn-elite">Simpan</button></div>
</div>