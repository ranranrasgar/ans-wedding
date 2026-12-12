<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slugger
{
    /** @param class-string<Model> $modelClass */
    public static function unique(string $modelClass, string $value, string $fallback = 'item', ?string $ignoreId = null): string
    {
        $base = Str::slug($value) ?: $fallback;
        $slug = $base;
        $i = 2;

        while (
            (method_exists($modelClass, 'withTrashed')
                ? $modelClass::withTrashed()->where('slug', $slug)
                : $modelClass::where('slug', $slug))
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
