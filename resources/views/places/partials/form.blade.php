<div class="grid md:grid-cols-2 gap-4">
<label class="block">Nama tempat<input name="nama" value="{{ old('nama', $place->nama ?? '') }}" required class="mt-1 w-full border rounded-lg p-3"></label>
<label class="block">Kategori<select name="kategori" required class="mt-1 w-full border rounded-lg p-3"><option value="wisata" @selected(old('kategori', $place->kategori ?? '')==='wisata')>Wisata</option><option value="kuliner" @selected(old('kategori', $place->kategori ?? '')==='kuliner')>Kuliner</option></select></label>
<label class="block">Kota<input name="kota" value="{{ old('kota', $place->kota ?? '') }}" required class="mt-1 w-full border rounded-lg p-3"></label>
<label class="block">Alamat<input name="alamat" value="{{ old('alamat', $place->alamat ?? '') }}" required class="mt-1 w-full border rounded-lg p-3"></label>
<label class="block">Harga rata-rata / tiket (Rp)<input name="harga" type="number" min="0" value="{{ old('harga', $place->harga ?? 0) }}" required class="mt-1 w-full border rounded-lg p-3"></label>
<label class="block">Rating<select name="rating" class="mt-1 w-full border rounded-lg p-3">@for($i=1;$i<=5;$i++)<option value="{{ $i }}" @selected((int)old('rating', $place->rating ?? 5)===$i)>{{ $i }} bintang</option>@endfor</select></label>
<label class="block md:col-span-2">URL foto (opsional)<input name="foto_url" type="url" value="{{ old('foto_url', $place->foto_url ?? '') }}" class="mt-1 w-full border rounded-lg p-3" placeholder="https://..."></label>
<label class="block md:col-span-2">Deskripsi<textarea name="deskripsi" rows="4" required class="mt-1 w-full border rounded-lg p-3">{{ old('deskripsi', $place->deskripsi ?? '') }}</textarea></label>
</div>
