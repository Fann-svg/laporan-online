<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Report extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'report_number',
        'user_id',
        'category_id',
        'title',
        'description',
        'photo',
        'address',
        'status',
        'admin_notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            if (empty($report->report_number)) {
                $report->report_number = self::generateReportNumber();
            }
        });

        static::deleting(function (Report $report) {
            if ($report->photo) {
                Storage::disk('public')->delete($report->photo);
            }
        });
    }

    public static function generateReportNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = "RPT-{$date}-";

        $lastReport = self::where('report_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        $sequence = $lastReport
            ? ((int) substr($lastReport->report_number, -4)) + 1
            : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo
            ? Storage::disk('public')->url($this->photo)
            : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SELESAI => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'warning',
            self::STATUS_DIPROSES => 'info',
            self::STATUS_SELESAI => 'success',
            default => 'secondary',
        };
    }
}
