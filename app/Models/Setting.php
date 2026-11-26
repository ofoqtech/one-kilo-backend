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
        'free_delivery_min_order_amount',
    ];

    protected function casts(): array
    {
        return [
            'free_delivery_enabled' => 'boolean',
            'free_delivery_days' => 'array',
            'free_delivery_min_order_amount' => 'decimal:2',
        ];
    }

    /**
     * Whether today is a free-delivery day, either because an admin switched the
     * manual override on, or today matches one of the configured recurring
     * weekdays (Carbon::dayOfWeek: 0=Sunday .. 6=Saturday). Does not yet account
     * for a minimum order amount — see isFreeDeliveryActive().
     */
    protected static function isFreeDeliveryScheduledToday(): bool
    {
        $settings = static::cachedSettings();

        if (! $settings) {
            return false;
        }

        if ($settings->free_delivery_enabled) {
            return true;
        }

        $days = $settings->free_delivery_days ?? [];

        return in_array(now()->dayOfWeek, $days, true);
    }

    /**
     * Whether delivery should currently be shown/charged as free.
     *
     * When a minimum order amount is configured, free delivery only applies to
     * orders that reach it; pass the cart/order subtotal so that can be checked.
     * Call sites that have no subtotal to compare against (e.g. browsing an
     * address book before any cart exists) must omit it, in which case this
     * only returns true when no minimum is configured at all — so the app never
     * advertises free delivery that a too-small order wouldn't actually get.
     */
    public static function isFreeDeliveryActive(?float $subtotal = null): bool
    {
        if (! static::isFreeDeliveryScheduledToday()) {
            return false;
        }

        $minAmount = static::cachedSettings()->free_delivery_min_order_amount;

        if ($minAmount === null || (float) $minAmount <= 0) {
            return true;
        }

        if ($subtotal === null) {
            return false;
        }

        return $subtotal >= (float) $minAmount;
    }

    protected static function cachedSettings(): ?self
    {
        static $settings = null;
        static $loaded = false;

        if (! $loaded) {
            $settings = static::first();
            $loaded = true;
        }

        return $settings;
    }
}
