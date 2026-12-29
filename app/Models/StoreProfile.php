<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class StoreProfile extends Model
{
    protected $table = 'store_profiles';

    protected $fillable = [
        'description',
        'phone',
        'address',
        'hours',
        'bank',
        'account_name',
        'account_number',
    ];

    public static function settings(): array
    {
        $profile = static::find(1);

        $fallback = Arr::except(
            config('bawangku', []),
            ['admin_email']
        );

        if (!$profile) {
            return $fallback;
        }

        return array_replace(
            $fallback,
            $profile->only($profile->getFillable())
        );
    }
}