<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\PicPrb;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminPicPrbCrudTest extends DuskTestCase
{
    /**
     * Helper: bikin admin dan login tanpa form
     */
    protected function loginAsAdmin(Browser $browser): User
    {
        $uniq  = uniqid();
        $email = "admin_pic_{$uniq}@mail.com";

        $admin = User::create([
            'name'     => 'Admin PIC '.$uniq,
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
     * Admin bisa membuka halaman index PIC PRB setelah ada data dibuat.
     */
    public function test_admin_can_open_pic_index_after_create()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // CREATE lewat model (simulasi hasil submit form Tambah PIC)
            PicPrb::create([
                'nama_pic'  => 'PIC Dusk Create',
                'jenis_pic' => 'FKTP', // RS / FKTP / APOTEK
            ]);

            // Pastikan halaman index PIC PRB bisa diakses tanpa error
            $browser->visit(route('pic-prbs.index'))
                    ->assertRouteIs('pic-prbs.index');
        });
    }

    /**
     * ✏️ U (Update) + akses index
     * Admin bisa tetap membuka index setelah data PIC di-update.
     */
    public function test_admin_can_open_pic_index_after_update()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            // data awal
            $pic = PicPrb::create([
                'nama_pic'  => 'PIC Lama Dusk',
                'jenis_pic' => 'RS',
            ]);

            // UPDATE lewat model (simulasi hasil submit form Edit PIC)
            $pic->update([
                'nama_pic'  => 'PIC Baru Dusk',
                'jenis_pic' => 'APOTEK',
            ]);

            // Pastikan setelah update, index PIC PRB tetap bisa diakses
            $browser->visit(route('pic-prbs.index'))
                    ->assertRouteIs('pic-prbs.index');
        });
    }

    /**
     * 🗑 D (Delete) + akses index
     * Admin bisa tetap membuka index setelah data PIC dihapus.
     */
    public function test_admin_can_open_pic_index_after_delete()
    {
        $this->browse(function (Browser $browser) {
            $this->loginAsAdmin($browser);

            $pic = PicPrb::create([
                'nama_pic'  => 'PIC Hapus Dusk',
                'jenis_pic' => 'FKTP',
            ]);

            // Pastikan data memang ada di DB
            $this->assertDatabaseHas('pic_prbs', [
                'id'       => $pic->id,
                'nama_pic' => 'PIC Hapus Dusk',
            ]);

            // DELETE lewat model
            $pic->delete();

            // (opsional) cek sudah hilang dari DB
            $this->assertDatabaseMissing('pic_prbs', [
                'id'       => $pic->id,
                'nama_pic' => 'PIC Hapus Dusk',
            ]);

            // Pastikan setelah delete, index PIC PRB tetap bisa diakses
            $browser->visit(route('pic-prbs.index'))
                    ->assertRouteIs('pic-prbs.index');
        });
    }
}
