@php
    $currentCategory = old('category', $question->category ?? 'TWK');
    $currentSubCategory = old('sub_category', $question->sub_category ?? '');
    $currentPackageId = old('tryout_package_id', $question->tryout_package_id ?? ($defaultPackageId ?? ''));
    $defaultWeights = $currentCategory === 'TKP' ? [5, 4, 3, 2, 1] : [5, 0, 0, 0, 0];
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri & Tengah: Data Utama Soal -->
    <div class="lg:col-span-2 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="tryout_package_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Paket Tryout</label>
                <select id="tryout_package_id" name="tryout_package_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
                    <option value="">-- Bank Soal Umum --</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}" @selected((string) $currentPackageId === (string) $pkg->id)>
                            {{ $pkg->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori SKD <span class="text-red-500">*</span></label>
                <select id="category" name="category" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
                    <option value="TWK" @selected($currentCategory === 'TWK')>TWK</option>
                    <option value="TIU" @selected($currentCategory === 'TIU')>TIU</option>
                    <option value="TKP" @selected($currentCategory === 'TKP')>TKP</option>
                </select>
            </div>

            <div>
                <label for="sub_category" class="block text-sm font-semibold text-slate-700 mb-1.5">Sub-Kategori Kisi-Kisi <span class="text-red-500">*</span></label>
                <select id="sub_category" name="sub_category" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
                    @foreach(($subCategories[$currentCategory] ?? []) as $sub)
                        <option value="{{ $sub }}" @selected($currentSubCategory === $sub)>{{ $sub }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="question_text" class="block text-sm font-semibold text-slate-700 mb-1.5">Teks Pertanyaan <span class="text-red-500">*</span></label>
            <textarea id="question_text" name="question_text" rows="4" required
                      placeholder="Tuliskan teks soal sesuai kaidah EYD V..."
                      class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">{{ old('question_text', $question->question_text ?? '') }}</textarea>
        </div>

        <!-- Opsi Jawaban A - E -->
        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-bold text-slate-900">Opsi Jawaban (A–E) & Bobot Nilai</h3>
                    <p id="weight-rule-hint" class="text-xs text-slate-600 mt-0.5"></p>
                </div>
                <span id="weight-live-badge" class="px-3 py-1 rounded-full text-xs font-bold"></span>
            </div>

            <div class="space-y-3">
                @foreach(['A', 'B', 'C', 'D', 'E'] as $idx => $label)
                    @php
                        $existingOption = $optionsByLabel[$label] ?? null;
                        $optText = old("options.{$label}.option_text", $existingOption->option_text ?? '');
                        $optWeight = (int) old("options.{$label}.score_weight", $existingOption->score_weight ?? $defaultWeights[$idx]);
                    @endphp
                    <div class="bg-white rounded-xl border border-slate-200 p-3.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#1E40AF] text-white font-extrabold text-sm flex items-center justify-center flex-shrink-0">
                            {{ $label }}
                        </div>

                        <div class="flex-1">
                            <input type="text"
                                   name="options[{{ $label }}][option_text]"
                                   value="{{ $optText }}"
                                   required
                                   placeholder="Teks opsi jawaban {{ $label }}..."
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
                        </div>

                        <div class="w-full sm:w-32 flex-shrink-0">
                            <label class="block text-[11px] font-semibold text-slate-500 mb-0.5">Bobot Skor</label>
                            <input type="number"
                                   name="options[{{ $label }}][score_weight]"
                                   value="{{ $optWeight }}"
                                   min="0" max="5" required
                                   class="option-weight-input w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-bold text-center focus:outline-none focus:ring-2 focus:ring-[#F59E0B]">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Pembahasan & Referensi -->
        <div class="space-y-4">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1.5">
                    <label for="explanation_text" class="block text-sm font-semibold text-slate-700">
                        Pembahasan Terstruktur (4 Bagian)
                        <span class="text-xs font-normal text-amber-700">(Wajib terisi sebelum Publish)</span>
                    </label>
                    <button type="button" id="insert-explanation-template"
                            class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#1E40AF] text-xs font-bold hover:bg-blue-100 self-start sm:self-auto">
                        Sisipkan Template 4 Bagian
                    </button>
                </div>
                <textarea id="explanation_text" name="explanation_text" rows="8"
                          placeholder="[CORE_ANSWER]&#10;...&#10;&#10;[STEP_BY_STEP]&#10;- ...&#10;&#10;[DISTRACTOR_NOTES]&#10;...&#10;&#10;[QUICK_TIP]&#10;..."
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">{{ old('explanation_text', $question->explanation_text ?? \App\Services\ExplanationFormatter::template()) }}</textarea>
                <p class="text-xs text-slate-500 mt-1">
                    Gunakan penanda wajib: <code>[CORE_ANSWER]</code> (maks. 20 kata), <code>[STEP_BY_STEP]</code> (2–4 poin <code>- ...</code>), <code>[DISTRACTOR_NOTES]</code>, dan <code>[QUICK_TIP]</code>.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="legal_reference" class="block text-sm font-semibold text-slate-700 mb-1.5">Referensi Dasar Hukum / Rumus</label>
                    <input id="legal_reference" type="text" name="legal_reference"
                           value="{{ old('legal_reference', $question->legal_reference ?? '') }}"
                           placeholder="Contoh: Pasal 1 ayat (3) UUD NRI 1945"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
                </div>

                <div>
                    <label for="youtube_video_id" class="block text-sm font-semibold text-slate-700 mb-1.5">ID Video YouTube Arena SKD (Opsional)</label>
                    <input id="youtube_video_id" type="text" name="youtube_video_id"
                           value="{{ old('youtube_video_id', $question->youtube_video_id ?? '') }}"
                           placeholder="Contoh: dQw4w9WgXcQ"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Media Gambar Figural & Panduan QA -->
    <div class="space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-3">
            <h3 class="font-bold text-slate-900 text-sm">Gambar Soal (TIU Figural)</h3>
            <p class="text-xs text-slate-500">Unggah PNG/JPG/WEBP/SVG (maks. 2 MB). Disimpan ke <code>storage/app/public/questions/</code>.</p>

            @if(isset($question) && $question->image_path)
                <div class="rounded-xl border border-slate-200 p-3 bg-slate-50 space-y-2">
                    <img src="{{ $question->image_url }}" alt="Gambar Soal" class="max-h-48 mx-auto rounded-lg object-contain">
                    <label class="inline-flex items-center gap-2 text-xs text-red-600 font-semibold cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-red-300 text-red-600">
                        <span>Hapus gambar saat ini</span>
                    </label>
                </div>
            @endif

            <input type="file" name="image" accept=".png,.jpg,.jpeg,.webp,.svg"
                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#1E40AF] hover:file:bg-blue-100">
        </div>

        <div class="rounded-2xl border border-amber-200 bg-[#FEF3C7]/60 p-5 space-y-2.5 text-xs text-amber-950">
            <div class="font-bold text-sm flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span>
                <span>Pedoman Quality Assurance (QA)</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-amber-900">
                <li><strong>TWK & TIU:</strong> Wajib tepat 1 opsi bernilai <strong>5</strong> dan 4 opsi bernilai <strong>0</strong>.</li>
                <li><strong>TKP:</strong> Wajib 5 opsi berjenjang dengan bobot unik <strong>5, 4, 3, 2, 1</strong>.</li>
                <li><strong>Alur Status:</strong> <code>Draft</code> → <code>Verified</code> → <code>Published</code>.</li>
                <li><strong>Format Pembahasan:</strong> Wajib memakai 4 blok <code>[CORE_ANSWER]</code>, <code>[STEP_BY_STEP]</code>, <code>[DISTRACTOR_NOTES]</code>, dan <code>[QUICK_TIP]</code> agar scannable di Flutter.</li>
                <li>Tombol <strong>Publish</strong> hanya aktif bila soal sudah <strong>Verified</strong> dan kolom <strong>Pembahasan</strong> terisi.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const subCategories = @json($subCategories);
        const categorySelect = document.getElementById('category');
        const subCategorySelect = document.getElementById('sub_category');
        const weightInputs = Array.from(document.querySelectorAll('.option-weight-input'));
        const hintEl = document.getElementById('weight-rule-hint');
        const badgeEl = document.getElementById('weight-live-badge');

        function populateSubCategories(selectedCategory, preferredSub) {
            const list = subCategories[selectedCategory] || [];
            subCategorySelect.innerHTML = '';
            list.forEach((item) => {
                const option = document.createElement('option');
                option.value = item;
                option.textContent = item;
                if (item === preferredSub) {
                    option.selected = true;
                }
                subCategorySelect.appendChild(option);
            });
        }

        function validateWeightsLive() {
            const category = categorySelect.value;
            const weights = weightInputs.map((el) => parseInt(el.value || '0', 10)).sort((a, b) => a - b);

            let isValid = false;
            if (category === 'TWK' || category === 'TIU') {
                hintEl.textContent = 'Aturan ' + category + ': Tepat 1 opsi berbobot 5 dan 4 opsi lainnya berbobot 0.';
                isValid = JSON.stringify(weights) === JSON.stringify([0, 0, 0, 0, 5]);
            } else {
                hintEl.textContent = 'Aturan TKP: 5 opsi wajib memiliki bobot unik 5, 4, 3, 2, dan 1.';
                isValid = JSON.stringify(weights) === JSON.stringify([1, 2, 3, 4, 5]);
            }

            if (isValid) {
                badgeEl.textContent = 'Bobot Valid';
                badgeEl.className = 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800';
            } else {
                badgeEl.textContent = 'Bobot Belum Sesuai';
                badgeEl.className = 'px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700';
            }
        }

        categorySelect.addEventListener('change', function () {
            populateSubCategories(this.value, '');
            validateWeightsLive();
        });

        weightInputs.forEach((el) => el.addEventListener('input', validateWeightsLive));
        validateWeightsLive();

        const templateBtn = document.getElementById('insert-explanation-template');
        const explanationTextarea = document.getElementById('explanation_text');
        const defaultTemplate = @json(\App\Services\ExplanationFormatter::template());
        if (templateBtn && explanationTextarea) {
            templateBtn.addEventListener('click', function () {
                if (explanationTextarea.value.trim() === '' || confirm('Ganti isi pembahasan saat ini dengan template 4 bagian?')) {
                    explanationTextarea.value = defaultTemplate;
                }
            });
        }
    })();
</script>
@endpush
