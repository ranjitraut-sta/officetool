<?php

namespace App\Core\Utils;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SlugGeneratorService
{
    public static function generateSlug(
        string $table,
        string $title,
        string $slugColumn = 'slug',
        ?int $ignoreId = null
    ): string {

        $slug = Str::slug($title);
        $originalSlug = $slug;

        $query = DB::table($table)->where($slugColumn, $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $i = 1;
        while ($query->exists()) {
            $slug = $originalSlug . '-' . $i;
            $query = DB::table($table)->where($slugColumn, $slug);

            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }

            $i++;
        }

        return $slug;
    }
}
