<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmailHistorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'code' => 'EMAIL_001',
                'recipient' => 'user1@example.com',
                'cc' => 'cc1@example.com,cc2@example.com',
                'bcc' => 'bcc1@example.com',
                'subject' => 'Welcome to Our Service',
                'body' => 'Dear User, welcome to our platform! Please explore and enjoy.',
                'error_message' => null,
                'status' => 1,
                'sent_at' => date('Y-m-d H:i:s'),
                'resent_times' => 0,
                'deleted_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'code' => 'EMAIL_002',
                'recipient' => 'user2@example.com',
                'cc' => null,
                'bcc' => null,
                'subject' => 'Password Reset Request',
                'body' => 'Hi, click here to reset your password: [link].',
                'error_message' => null,
                'status' => 0,
                'sent_at' => null,
                'resent_times' => 0,
                'deleted_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'code' => 'EMAIL_003',
                'recipient' => 'user3@example.com',
                'cc' => 'cc3@example.com',
                'bcc' => 'bcc3@example.com',
                'subject' => 'Order Confirmation',
                'body' => 'Your order #123 has been confirmed. Thank you!',
                'error_message' => 'Failed to send due to server error',
                'status' => 0,
                'sent_at' => null,
                'resent_times' => 1,
                'deleted_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        
        $this->db->table('email_histories')->insertBatch($data);
    }
}