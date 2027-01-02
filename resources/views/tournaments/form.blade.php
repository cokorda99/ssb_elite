<div class="content-card form-card">
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Nama Turnamen *</label><input name="title" class="form-control"
                value="{{ old('title',$tournament->title??'') }}" required></div>
        <div class="col-md-4"><label class="form-label">Jenjang / Kelompok Usia *</label><input name="age_level"
                class="form-control" value="{{ old('age_level',$tournament->age_level??'') }}"
                placeholder="Contoh: U-10, U-12, U-15" required></div>
        <div class="col-md-6"><label class="form-label">Waktu Turnamen *</label><input type="datetime-local"
                name="event_at" class="form-control"
                value="{{ old('event_at',isset($tournament)?$tournament->event_at->format('Y-m-d\TH:i'):'') }}"
                required></div>
        <div class="col-md-6"><label class="form-label">Lokasi *</label><input name="location" class="form-control"
                value="{{ old('location',$tournament->location??'') }}" required></div>
        <div class="col-md-12"><label class="form-label">Banner Turnamen</label><input type="file" name="banner"
                class="form-control" accept="image/*"><small class="text-muted">JPG, PNG, WEBP maksimal 5
                MB.</small>@if(isset($tournament)&&$tournament->banner_path)<img class="mt-2 rounded"
                src="{{ secure_asset('storage/'.$tournament->banner_path) }}" style="max-width:240px">@endif</div>
        <div class="col-12"><label class="form-label">Deskripsi *</label><textarea name="description" rows="5"
                class="form-control" required>{{ old('description',$tournament->description??'') }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Status *</label><select name="status" class="form-select">
                <option value="published" @selected(old('status',$tournament->
                    status??'published')==='published')>Publikasikan</option>
                <option value="draft" @selected(old('status',$tournament->status??'')==='draft')>Draft</option>
            </select></div>
    </div>
    <div class="form-actions"><a href="{{ route('tournaments.index') }}" class="btn btn-light">Batal</a><button
            class="btn btn-elite">Simpan Turnamen</button></div>
</div>