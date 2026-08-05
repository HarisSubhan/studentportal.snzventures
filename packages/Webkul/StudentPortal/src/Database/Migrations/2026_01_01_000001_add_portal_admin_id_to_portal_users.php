<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('student_portal')->table('portal_users', function (Blueprint $t) {
            $t->foreignId('portal_admin_id')->nullable()->constrained('portal_users')->nullOnDelete()->after('counselor_id');
        });
    }

    public function down(): void
    {
        Schema::connection('student_portal')->table('portal_users', function (Blueprint $t) {
            $t->dropForeign(['portal_admin_id']);
            $t->dropColumn('portal_admin_id');
        });
    }
};
