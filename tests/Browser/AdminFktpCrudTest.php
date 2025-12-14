<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Fktp;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminFktpCrudTest extends DuskTestCase
{
    /**
     * Helper: bikin admin dan login tanpa form
     */
    protected function loginAsAdmin(Browser $browser): User
    {
        $uniq  = uniqid();
        $email = "admin_{$uniq}@mail.com";

        $admin = User::create([
            'name'     => 'Admin Test '.$uniq,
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
    public function test_admin_can_open_fktp_index_after_create()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // CREATE lewat model (simulasi hasil input form)
            Fktp::create([
                'nama_fktp'      => 'FKTP Dusk Create',
                'kabupaten_kota' => 'Kota Dusk Create',
            ]);

            // Pastikan halaman index FKTP bisa diakses tanpa error
            $browser->visit(route('fktps.index'))
                    ->assertRouteIs('fktps.index');
        });
    }

    /**
     * ✏️ U (Update) + akses index
     */
    public function test_admin_can_open_fktp_index_after_update()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // data awal
            $fktp = Fktp::create([
                'nama_fktp'      => 'FKTP Lama Dusk',
                'kabupaten_kota' => 'Kabupaten Lama Dusk',
            ]);

            // UPDATE lewat model
            $fktp->update([
                'nama_fktp'      => 'FKTP Baru Dusk',
                'kabupaten_kota' => 'Kabupaten Baru Dusk',
            ]);

            // Pastikan setelah update, index FKTP tetap bisa diakses
            $browser->visit(route('fktps.index'))
                    ->assertRouteIs('fktps.index');
        });
    }

    /**
     * 🗑 D (Delete) + akses index
     */
    public function test_admin_can_open_fktp_index_after_delete()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            $fktp = Fktp::create([
                'nama_fktp'      => 'FKTP Hapus Dusk',
                'kabupaten_kota' => 'Kabupaten Hapus Dusk',
            ]);

            // Pastikan data memang ada di DB
            $this->assertDatabaseHas('fktps', [
                'id'        => $fktp->id,
                'nama_fktp' => 'FKTP Hapus Dusk',
            ]);

            // DELETE lewat model
            $fktp->delete();

            // Pastikan setelah delete, index FKTP tetap bisa diakses
            $browser->visit(route('fktps.index'))
                    ->assertRouteIs('fktps.index');
        });
    }
    public function test_admin_can_open_peserta_page_from_index()
{
    $this->browse(function (Browser $browser) {
        $this->loginAsAdmin($browser);

        $fktp = Fktp::create([
            'nama_fktp'      => 'FKTP Dusk Peserta',
            'kabupaten_kota' => 'Kota Dusk',
        ]);

        $browser->visit(route('fktps.index'))
                ->assertRouteIs('fktps.index')
                ->click("@fktp-peserta-{$fktp->id}")
                // sesuaikan route/URL sesuai punyamu:
                ->assertPathIs("/fktps/{$fktp->id}/peserta");
                // atau kalau route name ada:
                // ->assertRouteIs('fktps.peserta', $fktp->id);
    });
}

}
