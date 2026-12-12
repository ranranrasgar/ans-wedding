<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use App\Support\MediaStorage;
use App\Support\Slugger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use CleansUpMedia;
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    /** @var array<int, list<string>> */
    private static array $pendingCascadeMediaUrls = [];

    protected $guarded = [];

    public static function mediaUrlColumns(): array
    {
        return ['logo_url', 'cover_url'];
    }

    protected static function booted(): void
    {
        static::deleting(function (Vendor $vendor): void {
            $urls = [];

            foreach ($vendor->packages()->get() as $package) {
                if (filled($package->cover_url)) {
                    $urls[] = (string) $package->cover_url;
                }
                $package->update(['cover_url' => null, 'status' => 'inactive']);
            }

            foreach ($vendor->services()->with('media')->get() as $service) {
                foreach ($service->media as $media) {
                    if (filled($media->url)) {
                        $urls[] = (string) $media->url;
                    }
                    if (filled($media->thumbnail_url)) {
                        $urls[] = (string) $media->thumbnail_url;
                    }
                    $media->delete();
                }
                $service->update(['status' => 'inactive']);
            }

            foreach ($vendor->portfolios()->with('media')->get() as $portfolio) {
                if (filled($portfolio->cover_url)) {
                    $urls[] = (string) $portfolio->cover_url;
                }
                foreach ($portfolio->media as $media) {
                    $media->delete();
                }
                $portfolio->update(['cover_url' => null, 'status' => 'inactive']);
            }

            self::$pendingCascadeMediaUrls[spl_object_id($vendor)] = array_values(array_unique($urls));
        });

        static::deleted(function (Vendor $vendor): void {
            $vendor->forceFill(['logo_url' => null, 'cover_url' => null])->saveQuietly();

            $oid = spl_object_id($vendor);
            $urls = self::$pendingCascadeMediaUrls[$oid] ?? [];
            unset(self::$pendingCascadeMediaUrls[$oid]);

            foreach ($urls as $url) {
                MediaStorage::deleteByUrl($url);
            }
        });
    }

    public static function uniqueSlug(string $name, ?string $ignoreId = null): string
    {
        return Slugger::unique(static::class, $name, 'vendor', $ignoreId);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(VendorBankAccount::class);
    }

    public function payouts()
    {
        return $this->hasMany(VendorPayout::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
