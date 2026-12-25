<?php

use App\Models\Buku;
use Database\Seeders\KategoriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(KategoriSeeder::class);
});

test('web crud buku works end to end', function () {
    $this->get('/buku')->assertOk();

    $this->post('/buku', [
        'kd_buku' => 'B01',
        'judul_buku' => 'Pemrograman Laravel',
        'tahun_terbit' => '2026',
        'kd_kategori' => 'K01',
    ])->assertRedirect(route('buku.index'));

    $this->get('/buku')
        ->assertOk()
        ->assertSee('Pemrograman Laravel')
        ->assertSee('Pemrograman');

    $this->put('/buku/B01', [
        'judul_buku' => 'Pemrograman Laravel Lanjut',
        'tahun_terbit' => '2026',
        'kd_kategori' => 'K02',
    ])->assertRedirect(route('buku.index'));

    expect(Buku::find('B01')?->judul_buku)->toBe('Pemrograman Laravel Lanjut');

    $this->delete('/buku/B01')->assertRedirect(route('buku.index'));

    expect(Buku::find('B01'))->toBeNull();
});

test('api buku endpoints return expected json', function () {
    $this->postJson('/api/buku', [
        'kd_buku' => 'B02',
        'judul_buku' => 'Jaringan Komputer',
        'tahun_terbit' => '2025',
        'kd_kategori' => 'K02',
    ])
        ->assertCreated()
        ->assertJsonPath('status', true)
        ->assertJsonPath('data.kd_buku', 'B02');

    $this->getJson('/api/buku')
        ->assertOk()
        ->assertJsonPath('status', true)
        ->assertJsonPath('data.0.nama_kategori', 'Jaringan');

    $this->putJson('/api/buku/update/B02', [
        'judul_buku' => 'Jaringan Komputer Dasar',
        'tahun_terbit' => '2026',
        'kd_kategori' => 'K02',
    ])
        ->assertOk()
        ->assertJsonPath('data.judul_buku', 'Jaringan Komputer Dasar');

    $this->deleteJson('/api/buku/destroy/B02')
        ->assertOk()
        ->assertJsonPath('status', true);

    $this->deleteJson('/api/buku/destroy/B02')->assertNotFound();
});
