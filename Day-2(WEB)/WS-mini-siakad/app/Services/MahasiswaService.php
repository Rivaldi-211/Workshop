<?php

// app/Services/MahasiswaService.php

namespace App\Services;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class MahasiswaService
{
    public function getAllData(): Collection
    {
        return Mahasiswa::orderBy('name')->get();
    }

    public function createMahasiswa(array $data): Mahasiswa
    {
        $mahasiswa = Mahasiswa::create($data);

        return $mahasiswa;
    }

    public function updateMahasiswa(Mahasiswa $mahasiswa, array $data): Mahasiswa
    {
        $mahasiswa->update($data);

        return $mahasiswa->fresh();

    }

    public function deleteMahasiswa(Mahasiswa $mahasiswa): void
    {
        Log::info("Mahasiswa dihapus: {$mahasiswa->name} ({$mahasiswa->stambuk})");

        $mahasiswa->delete();
    }
}
