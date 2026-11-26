<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Setting extends Model
{
    use HasTranslations;

    protected $table = 'settings';

    /**
     * الحقول المترجمة (تتخزن كـ JSON في نفس الأعمدة)
     */
    public $translatable = [
        'site_name',
        'site_desc',
        'site_title',
        'site_address',
        'meta_key',
        'meta_desc',
    ];

    /**
     * الحقول القابلة للملء
     */
    protected $fillable = [
        'site_name',
        'site_desc',
        'site_title',
        'site_phone',
        'site_address',
        'site_email',
        'email_support',

        'facebook',
        'x_url',
        'youtube',
        'instagram',
        'tiktok',
        'linkedin',
        'whatsapp',

        'meta_key',
        'meta_desc',

        'logo',
        'favicon',

        'site_copyright',
        'promotion_url',

        'free_delivery_enabled',
        'free_delivery_days',
    ];

    protected function casts(): array
    {
        return [
            'free_delivery_enabled' => 'boolean',
            'free_delivery_days' => 'array',
        ];
    }

    /**
     * Whether delivery should currently be shown/charged as free, either because
     * an admin switched the manual override on, or today matches one of the
     * configured recurring weekdays (Carbon::dayOfWeek: 0=Sunday .. 6=Saturday).
     */
    public static function isFreeDeliveryActive(): bool
    {
        static $active = null;

        if ($active !== null) {
            return $active;
        }

        $settings = static::first();

        if (! $settings) {
            return $active = false;
        }

        if ($settings->free_delivery_enabled) {
            return $active = true;
        }

        $days = $settings->free_delivery_days ?? [];

        return $active = in_array(now()->dayOfWeek, $days, true);
    }
}
