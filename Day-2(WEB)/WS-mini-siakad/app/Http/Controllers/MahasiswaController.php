<?php

namespace App\Http\Controllers;

use App\Http\Requests\Mahasiswa\EditMahasiswaRequest;
use App\Http\Requests\Mahasiswa\StoreMahasiswaRequest;
use App\Models\Mahasiswa;
use App\Services\MahasiswaService;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected MahasiswaService $mahasiswaService) {}

    public function index()
    {
        $mahasiswa = $this->mahasiswaService->getAllData();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMahasiswaRequest $mahasiswa)
    {
        $this->mahasiswaService->createMahasiswa($mahasiswa->validated());

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $this->mahasiswaService->updateMahasiswa($mahasiswa, $request->validated());

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $this->mahasiswaService->deleteMahasiswa($mahasiswa);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }

    public function getDataApi()
    {
        $data = $this->mahasiswaService->getAllData();
        if ($data->isEmpty()) {
            return $this->sendError('Data mahasiswa tidak ditemukan.', [], 404);
        }

        return $this->sendResponse($data, 'Data mahasiswa berhasil diambil.');
    }
}
