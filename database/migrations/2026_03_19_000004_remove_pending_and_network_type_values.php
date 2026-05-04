<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('installations')->where('status', 'Pending')->update(['status' => 'Installed']);
        DB::table('installations')->whereNotNull('network_type')->update(['network_type' => '-']);
    }

    public function down(): void
    {
        // no-op
    }
};

