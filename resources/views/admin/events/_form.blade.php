@php
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 transition focus:border-karsa-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-karsa-500/20';
    $labelClass = 'mb-1.5 block text-sm font-semibold text-slate-800';
    $errorClass = 'mt-1.5 block text-xs font-medium text-red-600';
@endphp

{{-- INFORMASI UTAMA --}}
<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-lg font-semibold text-slate-800">Informasi Utama</h2>
        <p class="mt-0.5 text-sm text-slate-500">Identitas dasar dan deskripsi lengkap kegiatan yang akan ditampilkan di katalog.</p>
    </div>

    <div class="mt-6 space-y-5">
        <div class="grid gap-5 {{ $organizations->isNotEmpty() ? 'sm:grid-cols-2' : '' }}">
            @if ($organizations->isNotEmpty())
                <div>
                    <label for="organization_id" class="{{ $labelClass }}">
                        Organisasi Penyelenggara <span class="text-red-500">*</span>
                    </label>
                    <select id="organization_id" name="organization_id" class="{{ $inputClass }}">
                        <option value="">-- Pilih organisasi --</option>
                        @foreach ($organizations as $id => $nama)
                            <option value="{{ $id }}" @selected(old('organization_id', $event->organization_id) == $id)>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('organization_id') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
                </div>
            @endif

            <div>
                <label for="category" class="{{ $labelClass }}">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select id="category" name="category" class="{{ $inputClass }}">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($categories as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('category', $event->category) == $kode)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('category') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label for="title" class="{{ $labelClass }}">
                Judul Event <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   id="title"
                   name="title"
                   placeholder="Contoh: Seminar Nasional Teknologi Informasi 2026"
                   value="{{ old('title', $event->title) }}"
                   class="{{ $inputClass }}">
            @error('title') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="description" class="{{ $labelClass }}">
                Deskripsi <span class="text-red-500">*</span>
            </label>
            <textarea id="description"
                      name="description"
                      rows="5"
                      placeholder="Tuliskan rincian acara, narasumber, syarat peserta, dan manfaat kegiatan..."
                      class="{{ $inputClass }}">{{ old('description', $event->description) }}</textarea>
            @error('description') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </div>
    </div>
</section>

{{-- WAKTU, LOKASI & PENDAFTARAN --}}
<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-lg font-semibold text-slate-800">Waktu, Lokasi & Pendaftaran</h2>
        <p class="mt-0.5 text-sm text-slate-500">Jadwal pelaksanaan acara serta batas waktu dan tautan pendaftaran peserta.</p>
    </div>

    <div class="mt-6 space-y-5">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="event_date" class="{{ $labelClass }}">
                    Tanggal Acara <span class="text-red-500">*</span>
                </label>
                <input type="date"
                       id="event_date"
                       name="event_date"
                       value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}"
                       class="{{ $inputClass }}">
                @error('event_date') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="registration_deadline" class="{{ $labelClass }}">
                    Deadline Pendaftaran <span class="text-red-500">*</span>
                </label>
                <input type="date"
                       id="registration_deadline"
                       name="registration_deadline"
                       value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d')) }}"
                       class="{{ $inputClass }}">
                @error('registration_deadline') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="location" class="{{ $labelClass }}">
                    Lokasi <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="location"
                       name="location"
                       placeholder="Contoh: Auditorium Gedung A / Zoom Meeting"
                       value="{{ old('location', $event->location) }}"
                       class="{{ $inputClass }}">
                @error('location') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="registration_url" class="{{ $labelClass }}">
                    Tautan Pendaftaran <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                </label>
                <input type="url"
                       id="registration_url"
                       name="registration_url"
                       placeholder="https://..."
                       value="{{ old('registration_url', $event->registration_url) }}"
                       class="{{ $inputClass }}">
                @error('registration_url') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</section>

{{-- POSTER & TAG --}}
<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-lg font-semibold text-slate-800">Poster & Tag Event</h2>
        <p class="mt-0.5 text-sm text-slate-500">Unggah poster promosi dan pilih tag agar event lebih mudah ditemukan.</p>
    </div>

    <div class="mt-6 space-y-6">
        {{-- POSTER --}}
        <div>
            <label for="poster" class="{{ $labelClass }}">
                Poster <span class="text-xs font-normal text-slate-400">(JPG/PNG/WEBP, maks. 2 MB)</span>
            </label>

            <div class="mt-2 flex flex-col gap-5 sm:flex-row sm:items-start">
                @if ($event->poster_path)
                    <div class="w-full shrink-0 sm:w-44">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                            <img src="{{ asset($event->poster_path) }}"
                                 alt="Poster {{ $event->title }}"
                                 class="aspect-[4/3] w-full object-cover">
                        </div>
                        <p class="mt-1.5 text-center text-xs font-medium text-slate-500">Poster saat ini</p>
                    </div>
                @endif

                <div class="flex-1 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-4 transition hover:border-karsa-500">
                    <input type="file"
                           id="poster"
                           name="poster"
                           accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-karsa-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white file:transition hover:file:bg-karsa-800">

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200/80 pt-3">
                        <p class="text-xs text-slate-500">
                            {{ $event->poster_path ? 'Pilih file baru jika ingin mengganti poster saat ini.' : 'Format didukung: JPG, PNG, atau WEBP.' }}
                        </p>

                        <button type="button"
                                id="btn-preview-poster"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-karsa-700 hover:bg-karsa-50 hover:text-karsa-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            Pratinjau Poster
                        </button>
                    </div>
                </div>
            </div>

            @error('poster') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </div>

        {{-- TAGS --}}
        <div>
            <label for="tags" class="{{ $labelClass }}">
                Tag <span class="text-xs font-normal text-slate-400">(Opsional)</span>
            </label>
            <select id="tags"
                    name="tags[]"
                    multiple
                    size="5"
                    class="{{ $inputClass }} min-h-[120px]">
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}"
                            class="rounded-md px-2 py-1"
                            @selected(in_array($tag->id, old('tags', $event->tags->pluck('id')->toArray())))>
                        #{{ $tag->name }}
                    </option>
                @endforeach
            </select>

            <p class="mt-1.5 text-xs text-slate-500">
                Tahan <kbd class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-sans text-[11px] font-medium text-slate-700">Ctrl</kbd> (Windows) atau <kbd class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-sans text-[11px] font-medium text-slate-700">Cmd</kbd> (Mac) untuk memilih lebih dari satu tag.
            </p>

            @error('tags') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            @error('tags.*') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </div>
    </div>
</section>