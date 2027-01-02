<div class="content-card form-card">
    <div class="form-section-title">Profil Siswa</div>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input name="full_name" class="form-control" value="{{ old('full_name',$student->full_name??'') }}" required></div>
        <div class="col-md-3"><label class="form-label">Jenis Kelamin *</label><select name="gender" class="form-select" required><option value="L" @selected(old('gender',$student->gender??'')==='L')>Laki-laki</option><option value="P" @selected(old('gender',$student->gender??'')==='P')>Perempuan</option></select></div>
        <div class="col-md-3"><label class="form-label">Tanggal Lahir *</label><input type="date" name="birth_date" class="form-control" value="{{ old('birth_date',isset($student)?$student->birth_date->format('Y-m-d'):'') }}" required></div>
        <div class="col-md-6"><label class="form-label">Foto Profil</label><input type="file" name="photo" class="form-control" accept="image/*"><small class="text-muted">JPG, PNG atau WEBP. Maksimal 3 MB.</small>@if(isset($student) && $student->photo_path)<div class="mt-2"><img src="{{ secure_asset('storage/'.$student->photo_path) }}" alt="Foto siswa" width="90" height="90" style="object-fit:cover;border-radius:12px"></div>@endif</div>
        <div class="col-md-3"><label class="form-label">Nomor KIA</label><input name="kia_number" class="form-control" value="{{ old('kia_number',$student->kia_number??'') }}"></div>
        <div class="col-md-3"><label class="form-label">Nomor Akta Kelahiran</label><input name="birth_certificate_number" class="form-control" value="{{ old('birth_certificate_number',$student->birth_certificate_number??'') }}"></div>
        <div class="col-md-6"><label class="form-label">Kelompok Usia *</label><select name="age_group_id" class="form-select" required><option value="">Pilih kelompok</option>@foreach($groups as $g)<option value="{{ $g->id }}" @selected(old('age_group_id',$student->age_group_id??'')==$g->id)>{{ $g->name }} ({{ $g->min_age }}–{{ $g->max_age }} tahun)</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">SPP Bulanan Individual (Rp) *</label><input type="number" name="monthly_spp" class="form-control" value="{{ old('monthly_spp',$student->monthly_spp??'') }}" required><small class="text-muted">Nominal ditentukan khusus oleh admin untuk siswa ini.</small></div>
        <div class="col-md-6"><label class="form-label">Tanggal Bergabung *</label><input type="date" name="joined_at" class="form-control" value="{{ old('joined_at',isset($student)?$student->joined_at->format('Y-m-d'):now()->format('Y-m-d')) }}" required></div>
        <div class="col-md-6"><label class="form-label">Status *</label><select name="status" class="form-select"><option value="aktif" @selected(old('status',$student->status??'aktif')==='aktif')>Aktif</option><option value="tidak aktif" @selected(old('status',$student->status??'')==='tidak aktif')>Tidak Aktif</option></select></div>
    </div>
    <div class="form-section-title mt-4">Informasi Orang Tua / Wali</div>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Orang Tua / Wali *</label><input name="parent_name" class="form-control" value="{{ old('parent_name',$student->parent_name??'') }}" required></div>
        <div class="col-md-6"><label class="form-label">Nomor WhatsApp *</label><input name="parent_whatsapp" class="form-control" value="{{ old('parent_whatsapp',$student->parent_whatsapp??'') }}" placeholder="08xxxxxxxxxx" required></div>
    </div>
    @if(!isset($student))
        <div class="alert alert-info mt-4 mb-0"><b>Akun orang tua dibuat otomatis.</b><br>ID Login: dibuat otomatis setelah siswa disimpan. Password awal: <b>12345678</b>.</div>
    @else
        <div class="alert alert-warning mt-4 mb-0"><b>Akses orang tua:</b> ID siswa <b>{{ $student->student_code }}</b>. Centang opsi di bawah untuk mengatur ulang password menjadi 12345678.</div>
        <div class="form-check mt-3"><input type="checkbox" class="form-check-input" name="reset_parent_password" value="1" id="reset_parent_password"><label for="reset_parent_password" class="form-check-label">Reset password login orang tua menjadi 12345678</label></div>
    @endif
    <div class="form-actions"><a href="{{ route('siswa.index') }}" class="btn btn-light">Batal</a><button class="btn btn-elite">Simpan Data</button></div>
</div>
