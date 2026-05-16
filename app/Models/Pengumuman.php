<?php
namespace App\Models;

use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'pengumumen';

    // Pastikan author_id ada di sini
    protected $fillable = ['title', 'slug', 'body', 'excerpt', 'start_at','end_at','days','author_id'];
    protected $casts = [
        'days'     => 'array',
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
    ];

    /**
     * Relasi ke User (Admin)
     */
    public function author(): BelongsTo
    {
        // Kamu harus menambahkan 'author_id' secara eksplisit di sini
        // karena nama method-nya 'author', bukan 'user'
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }
}
