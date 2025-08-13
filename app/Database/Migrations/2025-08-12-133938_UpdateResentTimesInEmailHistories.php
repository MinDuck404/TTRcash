<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateResentTimesInEmailHistories extends Migration
{
    public function up()
{
    $this->db->query("ALTER TABLE email_histories MODIFY resent_times TINYINT(2) NOT NULL DEFAULT 0");
}

public function down()
{
    $this->db->query("ALTER TABLE email_histories MODIFY resent_times INT(10) NOT NULL DEFAULT 0");
}
}
