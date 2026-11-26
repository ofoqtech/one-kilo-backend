<?php

namespace App\Http\Resources;

use App\Models\Setting;
use App\Repositories\Api\Commerce\CartRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'governorate_id' => $this->governorate_id,
            'name' => $this->name,
            'shipping_price' => Setting::isFreeDeliveryActive(self::currentUserCartSubtotal())
                ? 0.0
                : round((float) $this->shipping_price, 2),
            'status' => (bool) $this->status,
        ];
    }

    /**
     * The signed-in user's current cart subtotal, so a free-delivery minimum
     * order amount can be checked even on endpoints with no cart in context.
     * Cached per-request since this resource is rendered in a collection.
     */
    private static function currentUserCartSubtotal(): ?float
    {
        static $subtotal = null;
        static $resolved = false;

        if ($resolved) {
            return $subtotal;
        }

        $resolved = true;
        $userId = auth('sanctum')->id();

        if (! $userId) {
            return $subtotal;
        }

        $cart = app(CartRepository::class)->findForUser($userId);

        return $subtotal = $cart?->subtotal();
    }
}
