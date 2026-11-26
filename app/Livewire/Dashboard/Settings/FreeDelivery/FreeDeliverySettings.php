<?php

namespace App\Livewire\Dashboard\Settings\FreeDelivery;

use App\Models\Setting;
use Livewire\Component;

class FreeDeliverySettings extends Component
{
    public bool $free_delivery_enabled = false;

    public array $free_delivery_days = [];

    public string $free_delivery_min_order_amount = '';

    public function mount(): void
    {
        $settings = Setting::first();

        $this->free_delivery_enabled = (bool) ($settings->free_delivery_enabled ?? false);
        $this->free_delivery_days = $settings->free_delivery_days ?? [];
        $this->free_delivery_min_order_amount = $settings?->free_delivery_min_order_amount !== null
            ? (string) $settings->free_delivery_min_order_amount
            : '';
    }

    public function rules(): array
    {
        return [
            'free_delivery_enabled' => ['required', 'boolean'],
            'free_delivery_days' => ['array'],
            'free_delivery_days.*' => ['integer', 'between:0,6'],
            'free_delivery_min_order_amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /** Toggling the manual switch saves immediately, no need to wait for the Save button. */
    public function updatedFreeDeliveryEnabled(): void
    {
        $this->save();
    }

    public function save(): void
    {
        $this->validate();

        $settings = Setting::first();

        if (! $settings) {
            return;
        }

        $minAmount = trim($this->free_delivery_min_order_amount);

        $settings->update([
            'free_delivery_enabled' => $this->free_delivery_enabled,
            'free_delivery_days' => $this->free_delivery_days,
            'free_delivery_min_order_amount' => $minAmount === '' ? null : round((float) $minAmount, 2),
        ]);

        $this->dispatch('notify', type: 'success', message: __('dashboard.update-successfully'));
    }

    public function render()
    {
        return view('dashboard.settings.free-delivery.free-delivery-settings');
    }
}
