<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Apotek;
use App\Models\Obat;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminObatCrudTest extends DuskTestCase
{
    /**
     * Helper: bikin admin dan login tanpa form
     */
    protected function loginAsAdmin(Browser $browser): User
    {
        $uniq  = uniqid();
        $email = "admin_obat_{$uniq}@mail.com";

        $admin = User::create([
            'name'     => 'Admin Obat '.$uniq,
            'no_hp'    => '08'.mt_rand(1000000000, 9999999999),
            'email'    => $email,
            'password' => Hash::make('Admin123@'),
            'role'     => 'admin',
        ]);

        $browser->loginAs($admin);

        return $admin;
    }

    /**
     * Helper: bikin 1 apotek dummy untuk relasi obat
     */
    protected function createApotek(): Apotek
    {
        return Apotek::create([
            'nama_apotek'    => 'Apotek Dusk Utama',
            'kota_kabupaten' => 'Kota Dusk',
        ]);
    }

    /**
     * ✅ C (Create) + akses list obat per apotek
     */
    public function test_admin_can_open_obat_list_after_create()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // 1. Bikin apotek
            $apotek = $this->createApotek();

            // 2. CREATE obat lewat model (simulasi hasil input form)
            Obat::create([
                'apotek_id' => $apotek->id,
                'nama_obat' => 'Obat Dusk Create',
                'kategori'  => 'Sediaan Tablet',
            ]);

            // 3. Buka halaman list obat untuk apotek ini
            $browser->visit('/apoteks/'.$apotek->id.'/obats')
                    ->assertPathIs('/apoteks/'.$apotek->id.'/obats');
        });
    }

    /**
     * ✏️ U (Update) + akses list obat per apotek
     */
    public function test_admin_can_open_obat_list_after_update()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            $apotek = $this->createApotek();

            // 1. Data awal
            $obat = Obat::create([
                'apotek_id' => $apotek->id,
                'nama_obat' => 'Obat Lama Dusk',
                'kategori'  => 'Sediaan Syrup',
            ]);

            // 2. UPDATE lewat model
            $obat->update([
                'nama_obat' => 'Obat Baru Dusk',
                'kategori'  => 'Sediaan Kapsul',
            ]);

            // 3. Halaman list obat tetap bisa diakses
            $browser->visit('/apoteks/'.$apotek->id.'/obats')
                    ->assertPathIs('/apoteks/'.$apotek->id.'/obats');
        });
    }

    /**
     * 🗑 D (Delete) + akses list obat per apotek
     */
    public function test_admin_can_open_obat_list_after_delete()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            $apotek = $this->createApotek();

            // 1. Bikin obat dulu
            $obat = Obat::create([
                'apotek_id' => $apotek->id,
                'nama_obat' => 'Obat Hapus Dusk',
                'kategori'  => 'Sediaan Salep',
            ]);

            // Pastikan ada di DB
            $this->assertDatabaseHas('obats', [
                'id'        => $obat->id,
                'nama_obat' => 'Obat Hapus Dusk',
            ]);

            // 2. DELETE lewat model
            $obat->delete();

            // (opsional) pastikan hilang dari DB
            $this->assertDatabaseMissing('obats', [
                'id'        => $obat->id,
                'nama_obat' => 'Obat Hapus Dusk',
            ]);

            // 3. Halaman list obat tetap bisa diakses
            $browser->visit('/apoteks/'.$apotek->id.'/obats')
                    ->assertPathIs('/apoteks/'.$apotek->id.'/obats');
        });
    }
}
