@php
    $isEdit = isset($package);
    $currentType = old('type', $package->type ?? 'cat_full');
    $isFree = old('is_free', $package->is_free ?? true);
    $isActive = old('is_active', $package->is_active ?? true);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Paket Tryout <span class="text-red-500">*</span></label>
        <input id="title" type="text" name="title" value="{{ old('title', $package->title ?? '') }}" required
               placeholder="Contoh: Simulasi CAT SKD CPNS 2026 - Paket 01"
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Deskripsi singkat cakupan materi dan target paket..."
                  class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">{{ old('description', $package->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="type" class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe Paket <span class="text-red-500">*</span></label>
        <select id="type" name="type" required
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
            <option value="cat_full" @selected($currentType === 'cat_full')>CAT Full (110 Soal / 100 Menit)</option>
            <option value="mini_quiz" @selected($currentType === 'mini_quiz')>Mini Quiz (Latihan Kilat)</option>
            <option value="akbar" @selected($currentType === 'akbar')>Tryout Akbar Nasional</option>
        </select>
    </div>

    <div>
        <label for="duration_minutes" class="block text-sm font-semibold text-slate-700 mb-1.5">Durasi (Menit) <span class="text-red-500">*</span></label>
        <input id="duration_minutes" type="number" name="duration_minutes" min="1" max="300"
               value="{{ old('duration_minutes', $package->duration_minutes ?? 100) }}" required
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Akses Paket</label>
        <div class="flex items-center gap-6 py-2">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                <input id="is_free" type="checkbox" name="is_free" value="1" @checked($isFree)
                       class="rounded border-slate-300 text-[#1E40AF] focus:ring-[#1E40AF]">
                <span class="font-medium">Paket Gratis (Freemium)</span>
            </label>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked($isActive)
                       class="rounded border-slate-300 text-[#1E40AF] focus:ring-[#1E40AF]">
                <span class="font-medium">Aktif Tayang</span>
            </label>
        </div>
    </div>

    <div>
        <label for="price" class="block text-sm font-semibold text-slate-700 mb-1.5">Harga (Rp) jika Berbayar</label>
        <input id="price" type="number" name="price" min="0" value="{{ old('price', $package->price ?? 0) }}"
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
        <p class="text-xs text-slate-400 mt-1">Otomatis bernilai 0 jika opsi Paket Gratis dicentang.</p>
    </div>

    <div>
        <label for="start_at" class="block text-sm font-semibold text-slate-700 mb-1.5">Jadwal Buka (Opsional / Tryout Akbar)</label>
        <input id="start_at" type="datetime-local" name="start_at"
               value="{{ old('start_at', isset($package->start_at) ? $package->start_at->format('Y-m-d\TH:i') : '') }}"
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
    </div>

    <div>
        <label for="end_at" class="block text-sm font-semibold text-slate-700 mb-1.5">Jadwal Tutup (Opsional / Tryout Akbar)</label>
        <input id="end_at" type="datetime-local" name="end_at"
               value="{{ old('end_at', isset($package->end_at) ? $package->end_at->format('Y-m-d\TH:i') : '') }}"
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E40AF]">
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const isFreeCheckbox = document.getElementById('is_free');
        const priceInput = document.getElementById('price');

        function syncPriceState() {
            if (isFreeCheckbox.checked) {
                priceInput.value = 0;
                priceInput.setAttribute('readonly', 'readonly');
                priceInput.classList.add('bg-slate-100', 'text-slate-500');
            } else {
                priceInput.removeAttribute('readonly');
                priceInput.classList.remove('bg-slate-100', 'text-slate-500');
            }
        }

        isFreeCheckbox.addEventListener('change', syncPriceState);
        syncPriceState();
    })();
</script>
@endpush
