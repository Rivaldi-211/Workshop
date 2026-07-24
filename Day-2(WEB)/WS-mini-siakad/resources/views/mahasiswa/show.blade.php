<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Detail Mahasiswa</h1>

    <div class="border rounded-lg p-4 max-w-md space-y-2">
        <div>
            <span class="block font-medium">Stambuk</span>
            <p class="text-gray-600">{{ $mahasiswa->stambuk }}</p>
        </div>
        <div>
            <span class="block font-medium">Nama</span>
            <p class="text-gray-600">{{ $mahasiswa->name }}</p>
        </div>
        <div>
            <span class="block font-medium">Jurusan</span>
            <p class="text-gray-600">{{ $mahasiswa->jurusan }}</p>
        </div>
    </div>

    <div class="flex gap-2 mt-4">
        <a href="{{ route('mahasiswa.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded">&larr; Kembali</a>
        <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a>
        <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST"
              onsubmit="return confirm('Yakin hapus data mahasiswa ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Hapus</button>
        </form>
    </div>
</div>
</body>
</html>
