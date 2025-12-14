<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminTest extends DuskTestCase
{
    public function test_admin_can_access_dashboard()
    {
        $this->browse(function (Browser $browser) {
            // 1. Buat user admin yang SELALU unik
            $uniq  = uniqid();
            $email = "admin_{$uniq}@mail.com";
            $noHp  = '08' . mt_rand(1000000000, 9999999999);

            $admin = User::create([
                'name'     => 'Admin Test ' . $uniq,
                'no_hp'    => $noHp,
                'email'    => $email,
                'password' => Hash::make('Admin123@'),
                'role'     => 'admin',
            ]);

            // 2. Langsung login sebagai admin (tanpa form login)
            $browser->loginAs($admin)
                ->visit(route('dashboard'))   // buka halaman dashboard
                ->assertRouteIs('dashboard'); // pastikan benar-benar di route dashboard
        });
    }
    /** @test */
    /** @test */
public function admin_login_fails_with_wrong_password()
{
    $this->browse(function (Browser $browser) {
        $uniq  = uniqid();
        $email = "admin_fail_{$uniq}@mail.com";

        User::create([
            'name'     => 'Admin Fail ' . $uniq,
            'no_hp'    => '08' . mt_rand(1000000000, 9999999999),
            'email'    => $email,
            'password' => Hash::make('Admin123@'),
            'role'     => 'admin',
        ]);

        $browser->logout()
    ->visit('/login')
    ->assertPathIs('/login')
    ->type('#email', $email)
    ->type('#password', 'password_salah')
    ->press('@login-button')   // ✅ BUKAN text
    ->assertPathIs('/login');

    });
}


}
