<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranslationUsage extends Model
{
    use HasFactory;

    protected $table = 'translation_usage';

    protected $fillable = [
        'user_id',
        'type',
        'used',
        'limit',
        // 'reset_date'
    ];

    protected $casts = [
        // 'reset_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExceeded()
    {
        if ($this->limit === 0) {
            return false;
        }
        return $this->used >= $this->limit;
    }

    public function getRemaining()
    {
        if ($this->limit === 0) {
            return null; // Ilimitado
        }
        return max(0, $this->limit - $this->used);
    }

    public function getPercentageUsed()
    {
        if ($this->limit === 0) {
            return 0;
        }
        return min(100, round(($this->used / $this->limit) * 100));
    }
}