<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $hasIdx = DB::select("SHOW INDEX FROM `team_members` WHERE Key_name = 'team_members_active_user_id_unique'");
        if (!empty($hasIdx)) {
            DB::statement('ALTER TABLE `team_members` DROP INDEX `team_members_active_user_id_unique`');
        }

        $hasCol = DB::select("SHOW COLUMNS FROM `team_members` LIKE 'active_user_id'");
        if (!empty($hasCol)) {
            DB::statement('ALTER TABLE `team_members` DROP COLUMN `active_user_id`');
        }
    }

    public function down(): void
    {
        $hasCol = DB::select("SHOW COLUMNS FROM `team_members` LIKE 'active_user_id'");
        if (empty($hasCol)) {
            DB::statement('ALTER TABLE `team_members` ADD COLUMN `active_user_id` BIGINT UNSIGNED GENERATED ALWAYS AS (CASE WHEN `left_at` IS NULL THEN `user_id` ELSE NULL END) STORED');
        }

        $hasIdx = DB::select("SHOW INDEX FROM `team_members` WHERE Key_name = 'team_members_active_user_id_unique'");
        if (empty($hasIdx)) {
            DB::statement('ALTER TABLE `team_members` ADD UNIQUE INDEX `team_members_active_user_id_unique` (`active_user_id`)');
        }
    }
};