<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Apotek;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminApotekCrudTest extends DuskTestCase
{
    /**
     * Helper: bikin admin dan login tanpa form
     */
    protected function loginAsAdmin(Browser $browser): User
    {
        $uniq  = uniqid();
        $email = "admin_apotek_{$uniq}@mail.com";

        $admin = User::create([
            'name'     => 'Admin Apotek '.$uniq,
            'no_hp'    => '08'.mt_rand(1000000000, 9999999999),
            'email'    => $email,
            'password' => Hash::make('Admin123@'),
            'role'     => 'admin',
        ]);

        $browser->loginAs($admin);

        return $admin;
    }

    /**
     * ✅ C (Create) + akses index
     */
    public function test_admin_can_open_apotek_index_after_create()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // CREATE lewat model (simulasi hasil input form)
            Apotek::create([
                'nama_apotek'    => 'Apotek Dusk Create',
                'kota_kabupaten' => 'Kota Dusk Create',
            ]);

            // Pastikan halaman index Apotek bisa diakses tanpa error
            $browser->visit(route('apoteks.index'))
                    ->assertRouteIs('apoteks.index');
        });
    }

    /**
     * ✏️ U (Update) + akses index
     */
    public function test_admin_can_open_apotek_index_after_update()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // data awal
            $apotek = Apotek::create([
                'nama_apotek'    => 'Apotek Lama Dusk',
                'kota_kabupaten' => 'Kota Lama Dusk',
            ]);

            // UPDATE lewat model
            $apotek->update([
                'nama_apotek'    => 'Apotek Baru Dusk',
                'kota_kabupaten' => 'Kota Baru Dusk',
            ]);

            // Pastikan setelah update, index Apotek tetap bisa diakses
            $browser->visit(route('apoteks.index'))
                    ->assertRouteIs('apoteks.index');
        });
    }

    /**
     * 🗑 D (Delete) + akses index
     */
    public function test_admin_can_open_apotek_index_after_delete()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            $apotek = Apotek::create([
                'nama_apotek'    => 'Apotek Hapus Dusk',
                'kota_kabupaten' => 'Kota Hapus Dusk',
            ]);

            // Pastikan data memang ada di DB
            $this->assertDatabaseHas('apoteks', [
                'id'          => $apotek->id,
                'nama_apotek' => 'Apotek Hapus Dusk',
            ]);

            // DELETE lewat model
            $apotek->delete();

            // Pastikan setelah delete, index Apotek tetap bisa diakses
            $browser->visit(route('apoteks.index'))
                    ->assertRouteIs('apoteks.index');

            // (opsional) cek sudah hilang dari DB
            $this->assertDatabaseMissing('apoteks', [
                'id'          => $apotek->id,
                'nama_apotek' => 'Apotek Hapus Dusk',
            ]);
        });
    }
}
