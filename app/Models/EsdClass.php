<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EsdClass extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'content',
        'thumbnail',
        'foto_kegiatan',
        'status',
        'link_modul',
        'media_pembelajaran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function comments()
{
    return $this->morphMany(Comment::class, 'commentable')->whereNull('parent_id')->latest();
}
protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        $model->slug = Str::slug($model->title);
    });

    static::updating(function ($model) {
        $model->slug = Str::slug($model->title);
    });
}


}
