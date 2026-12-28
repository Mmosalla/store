<?php

namespace Modules\Category\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use phpDocumentor\Reflection\Types\Self_;

class Category extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'slug',
        'parent_id'
    ];

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id' ,'id' )
            ->withDefault(['title' =>'دسته بندی اصلی']);
    }

    public function childCategory(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id' , 'id');
    }

    public static function getCategories(): array
    {
        $array=[];
        $categories = self::query()
            ->with('childCategory')
            ->where('parent_id',null)
            ->get();
        foreach ($categories as $category1) {
            $array[$category1->id] = $category1->title;
            foreach ($category1->childCategory as $category2) {
                $array[$category2->id] = ' - ' .$category2->title;
            }
        }
        return $array;
    }

    protected static function boot(): void
    {
        parent::boot();
        static::deleting(function ($category) {
            foreach ($category->childCategory()->get() as $child) {
                $child->delete();
            }
        });
    }
}
