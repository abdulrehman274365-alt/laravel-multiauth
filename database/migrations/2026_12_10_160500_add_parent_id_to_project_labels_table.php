<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_labels', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->after('project_id');
            $table->foreign('parent_id')->references('id')->on('project_labels')->cascadeOnDelete();
        });

        $parents = DB::table('project_labels')->whereNull('parent_id')->orderBy('id')->get();

        foreach ($parents as $parent) {
            $text = html_entity_decode(strip_tags(str_ireplace(
                ['<br>', '<br/>', '<br />', '&nbsp;'],
                ' ',
                (string) $parent->data
            )), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');

            if ($text !== '') {
                DB::table('project_labels')->insert([
                    'project_id' => $parent->project_id,
                    'parent_id' => $parent->id,
                    'label' => Str::limit($text, 255, ''),
                    'data' => $text,
                    'visibility' => $parent->visibility ?: 'public',
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('project_labels')->where('id', $parent->id)->update([
                'visibility' => 'public',
                'data' => '',
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_labels', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
        });
    }
};
