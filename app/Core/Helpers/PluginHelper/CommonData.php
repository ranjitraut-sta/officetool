<?php
namespace App\Core\Helpers\PluginHelper;

use Illuminate\Support\Facades\DB;

class CommonData
{
    public static function resolve(string $table, int $id)
    {
        return DB::table("$table as t")
            ->join('lessons as l', 'l.id', '=', "t.lesson_id")
            ->where('t.id', $id)
            ->select('l.course_id', 'l.module_id')
            ->first();
    }
}
