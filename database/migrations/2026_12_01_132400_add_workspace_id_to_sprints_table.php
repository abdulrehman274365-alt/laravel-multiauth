<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sprints', function (Blueprint $table) {
            $table->unsignedBigInteger('workspace_id')->nullable()->after('user_id');
            $table->index('workspace_id');
        });

        $sprints = DB::table('sprints')->select('id', 'user_id')->get();

        foreach ($sprints as $sprint) {
            $workspaceId = DB::table('tickets')
                ->join('board_areas', 'board_areas.id', '=', 'tickets.board_area_id')
                ->where('tickets.sprint_id', $sprint->id)
                ->select('board_areas.workspace_id', DB::raw('COUNT(*) as total'))
                ->groupBy('board_areas.workspace_id')
                ->orderByDesc('total')
                ->value('board_areas.workspace_id');

            if (!$workspaceId) {
                $workspaceId = DB::table('activity_logs')
                    ->where('model', 'Sprint')
                    ->where('general_log', 'like', '%sprint ID (' . $sprint->id . ')%')
                    ->whereNotNull('workspace_id')
                    ->orderBy('id')
                    ->value('workspace_id');
            }

            if (!$workspaceId) {
                $workspaces = DB::table('users_roles')
                    ->where('user_id', $sprint->user_id)
                    ->distinct()
                    ->pluck('workspace_id');

                if ($workspaces->count() === 1) {
                    $workspaceId = $workspaces->first();
                }
            }

            if ($workspaceId) {
                DB::table('sprints')->where('id', $sprint->id)->update([
                    'workspace_id' => $workspaceId,
                ]);
            }
        }
    }

    public function down()
    {
        Schema::table('sprints', function (Blueprint $table) {
            $table->dropIndex(['workspace_id']);
            $table->dropColumn('workspace_id');
        });
    }
};
