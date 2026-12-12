<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Category extends Model
{
    use CleansUpMedia;
    use HasFactory;
    use HasUuids;

    public static function mediaUrlColumns(): array
    {
        return ['image_url'];
    }

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'icon',
        'image_url',
        'sort_order',
        'status',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
