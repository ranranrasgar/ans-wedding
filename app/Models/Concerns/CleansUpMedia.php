<?php

namespace App\Models\Concerns;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Model;

/**
 * Menghapus file media lama di storage (Cloudflare R2 / disk public) secara otomatis
 * setiap kali kolom media diperbarui, dikosongkan, atau record dihapus agar tidak menumpuk sampah.
 */
trait CleansUpMedia
{
    /** @var array<int, list<string>> */
    private static array $pendingDeletedMediaUrls = [];

    /**
     * Daftar kolom URL media yang dikelola oleh model ini.
     *
     * @return list<string>
     */
    public static function mediaUrlColumns(): array
    {
        return [];
    }

    protected static function bootCleansUpMedia(): void
    {
        static::updated(function (Model $model): void {
            foreach (static::mediaUrlColumns() as $column) {
                if (! $model->wasChanged($column)) {
                    continue;
                }

                $oldUrl = $model->getRawOriginal($column) ?? $model->getOriginal($column);
                $newUrl = $model->getAttribute($column);

                if (filled($oldUrl) && $oldUrl !== $newUrl) {
                    MediaStorage::deleteByUrl((string) $oldUrl);
                }
            }
        });

        static::deleting(function (Model $model): void {
            $urls = [];
            foreach (static::mediaUrlColumns() as $column) {
                $val = $model->getAttribute($column);
                if (filled($val)) {
                    $urls[] = (string) $val;
                }
            }
            self::$pendingDeletedMediaUrls[spl_object_id($model)] = array_values(array_unique($urls));
        });

        static::deleted(function (Model $model): void {
            $oid = spl_object_id($model);
            $urls = self::$pendingDeletedMediaUrls[$oid] ?? [];
            unset(self::$pendingDeletedMediaUrls[$oid]);

            foreach ($urls as $url) {
                MediaStorage::deleteByUrl($url);
            }
        });
    }
}
