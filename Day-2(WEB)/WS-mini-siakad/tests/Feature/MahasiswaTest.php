<?php

use App\Models\Mahasiswa;

test('halaman edit mahasiswa dapat diakses', function () {
    $mahasiswa = Mahasiswa::create([
        'stambuk' => '12345678901',
        'name' => 'Budi Santoso',
        'jurusan' => 'Teknik Informatika',
    ]);

    $response = $this->get(route('mahasiswa.edit', $mahasiswa));

    $response->assertStatus(200);
    $response->assertSee('Budi Santoso');
    $response->assertSee('12345678901');
});

test('mahasiswa dapat diperbarui dengan data valid', function () {
    $mahasiswa = Mahasiswa::create([
        'stambuk' => '12345678901',
        'name' => 'Budi Santoso',
        'jurusan' => 'Teknik Informatika',
    ]);

    $response = $this->put(route('mahasiswa.update', $mahasiswa), [
        'stambuk' => '12345678901',
        'name' => 'Budi Santoso Updated',
        'jurusan' => 'Sistem Informasi',
    ]);

    $response->assertRedirect(route('mahasiswa.index'));
    $response->assertSessionHas('success', 'Mahasiswa berhasil diperbarui.');

    $this->assertDatabaseHas('mst_mahasiswa', [
        'id' => $mahasiswa->id,
        'stambuk' => '12345678901',
        'name' => 'Budi Santoso Updated',
        'jurusan' => 'Sistem Informasi',
    ]);
});

test('perbarui mahasiswa gagal jika stambuk bentrok dengan mahasiswa lain', function () {
    Mahasiswa::create([
        'stambuk' => '11111111111',
        'name' => 'User Pertama',
        'jurusan' => 'Teknik Informatika',
    ]);

    $mahasiswa2 = Mahasiswa::create([
        'stambuk' => '22222222222',
        'name' => 'User Kedua',
        'jurusan' => 'Sistem Informasi',
    ]);

    $response = $this->put(route('mahasiswa.update', $mahasiswa2), [
        'stambuk' => '11111111111',
        'name' => 'User Kedua Edit',
        'jurusan' => 'Sistem Informasi',
    ]);

    $response->assertSessionHasErrors('stambuk');
});
