<div>
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" wire:model.live="free_delivery_enabled">
            </div>
            <span class="fw-semibold">
                {{ $free_delivery_enabled ? __('dashboard.free-delivery-active-now') : __('dashboard.free-delivery-inactive-now') }}
            </span>
        </div>
        <small class="text-muted">{{ __('dashboard.free-delivery-manual-hint') }}</small>
        @include('dashboard.includes.error', ['property' => 'free_delivery_enabled'])
    </div>

    <hr>

    <div class="mb-3">
        <label class="col-form-label d-block fw-semibold">{{ __('dashboard.free-delivery-recurring-days') }}</label>
        <small class="text-muted d-block mb-2">{{ __('dashboard.free-delivery-recurring-hint') }}</small>

        <div class="d-flex flex-wrap gap-3">
            @foreach ([0 => 'sunday', 1 => 'monday', 2 => 'tuesday', 3 => 'wednesday', 4 => 'thursday', 5 => 'friday', 6 => 'saturday'] as $value => $key)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="{{ $value }}"
                           id="free_delivery_day_{{ $value }}" wire:model="free_delivery_days">
                    <label class="form-check-label" for="free_delivery_day_{{ $value }}">
                        {{ __('dashboard.day-' . $key) }}
                    </label>
                </div>
            @endforeach
        </div>
        @include('dashboard.includes.error', ['property' => 'free_delivery_days'])
    </div>

    <button type="button" wire:click="save" class="btn btn-primary waves-effect">
        {{ __('dashboard.save') }}
    </button>
</div>
