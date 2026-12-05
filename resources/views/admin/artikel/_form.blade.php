@csrf

<div class="row g-3">
    {{-- Konten --}}
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
            <div class="card-body">
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                    <input type="text" id="judul" name="judul" required maxlength="200"
                           value="{{ old('judul', $article->judul) }}"
                           class="form-control form-control-lg @error('judul') is-invalid @enderror"
                           placeholder="Mis. Pembukaan Pelatihan Kepemimpinan Pengawas Angkatan I">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="ringkasan" class="form-label fw-semibold">Ringkasan</label>
                    <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="300"
                              class="form-control @error('ringkasan') is-invalid @enderror"
                              placeholder="1–2 kalimat yang tampil di kartu artikel pada landing page.">{{ old('ringkasan', $article->ringkasan) }}</textarea>
                    <div class="form-text">Opsional, maksimal 300 karakter. Bila kosong, diambil dari awal isi artikel.</div>
                    @error('ringkasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="isi" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
                    <textarea id="isi" name="isi" rows="14" required maxlength="50000"
                              class="form-control @error('isi') is-invalid @enderror"
                              placeholder="Tulis isi artikel. Pisahkan paragraf dengan baris kosong.">{{ old('isi', $article->isi) }}</textarea>
                    <div class="form-text">Pisahkan paragraf dengan baris kosong (tekan Enter dua kali).</div>
                    @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Sampul & publikasi --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
            <div class="card-body">
                <label for="gambar" class="form-label fw-semibold">
                    Gambar Sampul @if (! $article->exists)<span class="text-danger">*</span>@endif
                </label>
                <div class="ratio ratio-16x9 rounded overflow-hidden bg-light mb-2 border">
                    <img id="pratinjau-gambar" src="{{ $article->imageUrl() }}" alt="Pratinjau gambar sampul"
                         style="object-fit: cover;" @class(['d-none' => ! $article->imageUrl()])>
                    <div id="pratinjau-kosong" @class(['d-flex align-items-center justify-content-center text-muted small', 'd-none' => $article->imageUrl()])>
                        <span><i class="fas fa-image me-1" aria-hidden="true"></i>Belum ada gambar</span>
                    </div>
                </div>
                <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
                       @required(! $article->exists)
                       class="form-control @error('gambar') is-invalid @enderror">
                <div class="form-text">JPG, PNG, atau WEBP, maks. 2 MB. Disarankan rasio 16:9, mis. 1280 &times; 720 px.
                    @if ($article->exists) Biarkan kosong untuk memakai gambar saat ini. @endif
                </div>
                @error('gambar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_published" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1"
                           @checked(old('is_published', $article->is_published))>
                    <label class="form-check-label fw-semibold" for="is_published">Terbitkan di landing page</label>
                </div>

                <label for="published_at" class="form-label fw-semibold">Tanggal Terbit</label>
                <input type="datetime-local" id="published_at" name="published_at"
                       value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                       class="form-control @error('published_at') is-invalid @enderror">
                <div class="form-text">Isi tanggal mendatang untuk menjadwalkan. Kosongkan untuk terbit sekarang.</div>
                @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror

                <label for="tautan_eksternal" class="form-label fw-semibold mt-3">Tautan Eksternal</label>
                <input type="url" id="tautan_eksternal" name="tautan_eksternal" maxlength="500"
                       value="{{ old('tautan_eksternal', $article->tautan_eksternal) }}"
                       class="form-control @error('tautan_eksternal') is-invalid @enderror"
                       placeholder="https://…">
                <div class="form-text">Opsional. Bila diisi, tombol "Baca Selengkapnya" membuka tautan ini (mis. e-journal).</div>
                @error('tautan_eksternal')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary flex-fill">Batal</a>
            <button type="submit" class="btn btn-primary flex-fill"><i class="fas fa-save me-1" aria-hidden="true"></i>{{ $submitLabel }}</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Pratinjau gambar sampul sebelum diunggah.
    document.getElementById('gambar')?.addEventListener('change', (event) => {
        const file = event.target.files[0];
        const img = document.getElementById('pratinjau-gambar');
        const kosong = document.getElementById('pratinjau-kosong');
        if (!file) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
        kosong.classList.add('d-none');
        kosong.classList.remove('d-flex');
    });
</script>
@endpush
