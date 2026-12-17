<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // perusahaan milik Owner sendiri, jadi pihaknya cukup bernama "Owner" (kode company_owner tidak berubah)
    public function up(): void
    {
        DB::table('profit_share_parties')->where('code', 'company_owner')->update(['label' => 'Owner', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('profit_share_parties')->where('code', 'company_owner')->update(['label' => 'Kas Perusahaan dan Owner', 'updated_at' => now()]);
    }
};
