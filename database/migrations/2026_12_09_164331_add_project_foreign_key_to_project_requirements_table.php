
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_requirements', function (Blueprint $table) {
            $table->foreign('project_id', 'project_requirements_project_fk')
                ->references('id')
                ->on('projects')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('project_requirements', function (Blueprint $table) {
            $table->dropForeign('project_requirements_project_fk');
        });
    }
};
