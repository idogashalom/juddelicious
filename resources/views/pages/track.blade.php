@extends('layouts.app')

@section('title', 'Track Order - ' . $order->delivery_code)

@section('content')
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row g-4">
            <!-- Order Info & Timeline -->
            <div class="col-lg-5">
                <div class="card-premium p-4 border-0 shadow-sm rounded-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="fw-bold mb-1">Track Order</h3>
                            <p class="text-secondary small mb-0">Code: <span class="text-gold fw-bold">{{ $order->delivery_code }}</span></p>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 bg-gold text-dark">
                            {{ ucfirst($order->delivery_status) }}
                        </span>
                    </div>

                    <div class="tracking-timeline py-3">
                        <div class="timeline-item d-flex gap-3 mb-4 {{ in_array($order->delivery_status, ['preparing', 'on_the_way', 'delivered']) ? 'active' : '' }}">
                            <div class="timeline-icon bg-white border border-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-box text-gold"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Order Preparing</h6>
                                <p class="text-secondary small mb-0">We are preparing your delicious meal.</p>
                            </div>
                        </div>

                        <div class="timeline-item d-flex gap-3 mb-4 {{ in_array($order->delivery_status, ['on_the_way', 'delivered']) ? 'active' : '' }}">
                            <div class="timeline-icon bg-white border border-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-motorcycle text-gold"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">On The Way</h6>
                                <p class="text-secondary small mb-0">Our rider is heading to your location.</p>
                            </div>
                        </div>

                        <div class="timeline-item d-flex gap-3 {{ $order->delivery_status == 'delivered' ? 'active' : '' }}">
                            <div class="timeline-icon bg-white border border-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-check text-gold"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Delivered</h6>
                                <p class="text-secondary small mb-0">Enjoy your meal!</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="order-details">
                        <h6 class="fw-bold mb-3">Order Summary</h6>
                        <div class="vstack gap-2">
                            @foreach($order->items as $item)
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-secondary">{{ $item->quantity }}x {{ $item->product->name }}</span>
                                <span class="small fw-bold">₦{{ number_format($item->price * $item->quantity, 2) }}</span>
                            </div>
                            @endforeach
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold text-gold">₦{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="col-lg-7">
                <div class="card-premium border-0 shadow-sm rounded-4 h-100 overflow-hidden" style="min-height: 500px;">
                    <div id="map" style="width: 100%; height: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .timeline-item {
        position: relative;
        opacity: 0.5;
        transition: opacity 0.3s;
    }
    .timeline-item.active {
        opacity: 1;
    }
    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 19px;
        top: 40px;
        bottom: -24px;
        width: 2px;
        background: #eee;
        z-index: 0;
    }
    .timeline-item.active:not(:last-child)::after {
        background: #FFD700;
    }
    .timeline-icon {
        position: relative;
        z-index: 1;
    }
    .timeline-item.active .timeline-icon {
        border-color: #FFD700 !important;
    }
</style>

@if($order->latitude && $order->longitude)
<script>
    function initMap() {
        const orderLocation = { lat: {{ $order->latitude }}, lng: {{ $order->longitude }} };
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: orderLocation,
            styles: [
                {
                    "featureType": "all",
                    "elementType": "labels.text.fill",
                    "stylers": [{"saturation": 36}, {"color": "#333333"}, {"lightness": 40}]
                },
                {
                    "featureType": "all",
                    "elementType": "labels.text.stroke",
                    "stylers": [{"visibility": "on"}, {"color": "#ffffff"}, {"lightness": 16}]
                }
            ]
        });

        const marker = new google.maps.Marker({
            position: orderLocation,
            map: map,
            title: "Delivery Rider",
            icon: {
                url: "{{ asset('images/rider-icon.png') }}",
                scaledSize: new google.maps.Size(40, 40)
            }
        });
        
        // Auto-refresh coordinates every 30 seconds
        setInterval(() => {
            fetch(`/api/order/{{ $order->delivery_code }}/location`)
                .then(response => response.json())
                .then(data => {
                    if (data.latitude && data.longitude) {
                        const newPos = { lat: parseFloat(data.latitude), lng: parseFloat(data.longitude) };
                        marker.setPosition(newPos);
                        map.panTo(newPos);
                    }
                });
        }, 30000);
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer></script>
@else
<div class="d-flex align-items-center justify-content-center h-100 bg-light text-secondary">
    <div class="text-center p-5">
        <i class="fas fa-map-marker-alt fs-1 mb-3"></i>
        <h5>Waiting for rider's location...</h5>
        <p class="small">The map will appear once the rider starts moving.</p>
    </div>
</div>
@endif

@endsection
