@extends('dashboard.master', ['title' => 'Free Delivery Setting'])
@section('freeDelivery-active', 'active')
@section('settings-open', 'open')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('dashboard.free-delivery-settings') }}</h4>
                </div>

                <div class="card-body">
                    @livewire('dashboard.settings.free-delivery.free-delivery-settings')
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Livewire.on('notify', function(data) {
                Swal.fire({
                    position: 'top-start',
                    icon: data.type ?? 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 1500,
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                });
            });
        });
    </script>
@endpush
