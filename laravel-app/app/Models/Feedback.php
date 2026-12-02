<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const TYPE_SAPA = 'sapa';
    public const TYPE_MASUKAN = 'masukan';

    protected $fillable = [
        'name',
        'email',
        'type',
        'message',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Hanya masukan bertipe 'masukan' yang berstatus 'approved' yang layak tampil sebagai testimoni publik.
     */
    public function scopePublishedTestimonials(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED)
            ->where('type', self::TYPE_MASUKAN)
            ->latest('reviewed_at')
            ->latest('created_at');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === self::TYPE_MASUKAN ? 'Beri Masukan' : 'Sapa Kami';
    }
}
