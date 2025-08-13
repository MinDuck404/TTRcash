<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'meta_key'   => 'site_name',
                'meta_value' => 'TTRCash',
                'label'      => 'Site Name',
                'field_type' => 'text',
                'options'    => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'meta_key'   => 'default_currency',
                'meta_value' => 'USD',
                'label'      => 'Default Currency',
                'field_type' => 'select',
                'options'    => json_encode(['USD', 'EUR', 'VND']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'meta_key'   => 'max_login_attempts',
                'meta_value' => '5',
                'label'      => 'Max Login Attempts',
                'field_type' => 'number',
                'options'    => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        
        $this->db->table('system_settings')->insertBatch($data);
    }
}