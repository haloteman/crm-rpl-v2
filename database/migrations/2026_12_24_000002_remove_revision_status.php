<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // status Revisi dihapus: revisi adalah bagian dari pengerjaan dan dicatat di riwayat progres
    public function up(): void
    {
        foreach (['order' => ['orders', 'order_status_histories'], 'project' => ['projects', 'project_status_histories']] as $scope => [$tabel, $riwayat]) {
            $revisi = DB::table('status_definitions')->where('scope', $scope)->where('code', 'revisi')->value('id');
            $dikerjakan = DB::table('status_definitions')->where('scope', $scope)->where('code', 'dikerjakan')->value('id');

            if (! $revisi) {
                continue;
            }

            DB::table($tabel)->where('status_id', $revisi)->update(['status_id' => $dikerjakan]);
            DB::table($riwayat)->where('to_status', 'revisi')->update(['to_status' => 'dikerjakan']);
            DB::table($riwayat)->where('from_status', 'revisi')->update(['from_status' => 'dikerjakan']);
            DB::table('status_definitions')->where('id', $revisi)->delete();

            foreach (DB::table('status_definitions')->where('scope', $scope)->get() as $s) {
                $berikutnya = array_values(array_diff(json_decode($s->allowed_next ?: '[]', true), ['revisi']));
                DB::table('status_definitions')->where('id', $s->id)->update(['allowed_next' => json_encode($berikutnya)]);
            }
        }
    }

    public function down(): void {}
};
