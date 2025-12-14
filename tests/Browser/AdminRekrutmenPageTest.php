<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Rekrutmen; // <-- pastikan modelnya benar (sesuaikan kalau nama modelmu beda)
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\Farmasi;
use App\Models\FKTP;

class AdminRekrutmenPageTest extends DuskTestCase
{
    /**
     * Helper: bikin admin dan login tanpa form
     */
    protected function loginAsAdmin(Browser $browser): User
    {
        $uniq  = uniqid();
        $email = "admin_rekrutmen_{$uniq}@mail.com";

        $admin = User::create([
            'name'     => 'Admin Rekrutmen ' . $uniq,
            'no_hp'    => '08' . mt_rand(1000000000, 9999999999),
            'email'    => $email,
            'password' => Hash::make('Admin123@'),
            'role'     => 'admin',
        ]);

        $browser->loginAs($admin);

        return $admin;
    }

    /**
     * ✅ Admin bisa akses halaman index rekrutmen
     */
    public function test_admin_can_open_rekrutmen_index_page()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            $browser->visit(route('rekrutmens.index'))
                    ->assertRouteIs('rekrutmens.index')
                    // pastikan ada header khas halamanmu
                    ->assertSee('Data Rekrutmen Peserta PRB');
        });
    }

    /**
     * ✅ Admin bisa akses halaman create rekrutmen
     */
    public function test_admin_can_open_rekrutmen_create_page()
{
    $this->browse(function (Browser $browser) {
        $this->loginAsAdmin($browser);

        // FKTP: sesuai model kamu (tanpa alamat)
        FKTP::create([
            'nama_fktp' => 'FKTP Test Dusk',
            'kabupaten_kota' => 'Kota Test',
        ]);

        // Farmasi: alamat WAJIB (kontak kalau di DB kamu NOT NULL, isi juga)
        Farmasi::create([
            'nama_rs' => 'RS Test Dusk',
            'alamat'  => 'Jl. Testing No. 1',
            'kota'    => 'Kota Test',
            'kontak'  => '081234567890', // kalau kontak nullable boleh hapus
        ]);

        $browser->visit(route('rekrutmens.create'))
            ->assertRouteIs('rekrutmens.create')
            ->assertPresent('@rekrutmen-form'); // kita bikin ini di blade (lihat bagian C)
    });
}



    /**
     * ✅ Admin bisa akses halaman edit rekrutmen (butuh 1 data)
     * Catatan: kita buat data minimal lewat model.
     * Kalau tabelmu wajib banyak kolom / FK, sesuaikan field di bawah.
     */
    public function test_admin_can_open_rekrutmen_edit_page()
{
    $this->browse(function (Browser $browser) {
        $this->loginAsAdmin($browser);

        $fktp = FKTP::create([
            'nama_fktp' => 'FKTP Dusk',
            'kabupaten_kota' => 'Kota Dusk',
        ]);

        Farmasi::create([
            'nama_rs' => 'RS Dusk',
            'alamat'  => 'Jl. Dusk No. 99',
            'kota'    => 'Kota Dusk',
            'kontak'  => '081111111111', // kalau kontak nullable boleh hapus
        ]);

        $rekrutmen = Rekrutmen::create([
            'tanggal_prb'     => now()->toDateString(),
            'nama_fkrtl'      => 'RS Dusk', // penting: samakan dengan nama_rs biar dropdown/relasi aman
            'nama_peserta'    => 'Peserta Dusk',
            'nomor_kartu_jkn' => '0001A23456789B123456',
            'nomor_hp'        => '081234567890',
            'fktp_id'         => $fktp->id,
            'link_srb'        => 'srb/dummy.pdf',
        ]);

        $browser->visit(route('rekrutmens.edit', $rekrutmen->id))
            ->assertRouteIs('rekrutmens.edit', $rekrutmen->id)
            ->assertPresent('@rekrutmen-form'); // sama: pakai selector, bukan teks
    });
}

}
