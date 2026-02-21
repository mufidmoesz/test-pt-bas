<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Customer extends Model
{
    use HasFactory;

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'status',
    ];

    public function getRouteKeyName()
    {
        return 'user_id';
    }

    protected static function booted(): void
    {
        static::creating(function (Customer $customer) {
            if (empty($customer->user_id)) {
                $customer->user_id = static::generateUserId();
            }
        });
    }

    public static function generateUserId(): string
    {
        $datePrefix = Carbon::now()->format('dmY');

        $latestId = static::where('user_id', 'like', $datePrefix . '%')
            ->orderByDesc('user_id')
            ->value('user_id');

        $sequence = $latestId
            ? ((int) substr($latestId, 8)) + 1
            : 1;

        return $datePrefix . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
    }
}
