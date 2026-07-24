<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Edit Mahasiswa</h1>

    <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}" class="space-y-4 max-w-md">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium">Stambuk</label>
            <input type="text" name="stambuk" value="{{ old('stambuk', $mahasiswa->stambuk) }}" class="border rounded w-full p-2">
            @error('stambuk') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $mahasiswa->name) }}" class="border rounded w-full p-2">
            @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium">Jurusan</label>
            <select name="jurusan" class="border rounded w-full p-2">
                <option value="Teknik Informatika" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                <option value="Sistem Informasi" {{ old('jurusan', $mahasiswa->jurusan) == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                <option value="Ilmu Komputer" {{ old('jurusan', $mahasiswa->jurusan) == 'Ilmu Komputer' ? 'selected' : '' }}>Ilmu Komputer</option>
            </select>
            @error('jurusan') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('mahasiswa.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
