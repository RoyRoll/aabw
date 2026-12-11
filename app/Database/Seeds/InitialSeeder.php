<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Myth\Auth\Entities\User;
use Myth\Auth\Models\UserModel;

class InitialSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('akun1s')->countAll() === 0) {
            $this->call('SeederAkun1');
        }

        if ($this->db->table('akun2s')->countAll() === 0) {
            $this->call('SeederAkun2');
        }

        if ($this->db->table('akun3s')->countAll() === 0) {
            $this->call('SeederAkun3');
        }

        if ($this->db->table('tbl_status')->countAll() === 0) {
            $this->call('SeederStatus');
        }

        if ($this->db->table('tbl_transaksi')->countAll() === 0) {
            $this->call('SeederTransaksi');
        }

        if ($this->db->table('tbl_penyesuaian')->countAll() === 0) {
            $this->call('SeederPenyesuaian');
        }

        if ($this->db->table('users')->countAll() === 0) {
            $users = model(UserModel::class);
            $user  = new User([
                'username' => getenv('DEMO_USER') ?: 'admin',
                'email'    => getenv('DEMO_EMAIL') ?: 'admin@aabw.local',
                'password' => getenv('DEMO_PASS') ?: 'Admin123!',
                'active'   => 1,
            ]);
            $users->save($user);
        }
    }
}
