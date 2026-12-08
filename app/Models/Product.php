<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id','brand_id','name','slug','sku','short_description','description','price','compare_at_price','stock','status','is_featured','seo'];
    protected $casts = ['price' => 'decimal:2','compare_at_price' => 'decimal:2','is_featured' => 'boolean','seo' => 'array'];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function variants(): HasMany { return $this->hasMany(ProductVariant::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }
    public function tags(): BelongsToMany { return $this->belongsToMany(Tag::class); }
}
