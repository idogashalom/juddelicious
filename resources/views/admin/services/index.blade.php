@extends('layouts.admin')

@section('title', 'Manage Services')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Services & Packages</h3>
        <p class="text-secondary mb-0">Manage your catering packages and event services.</p>
    </div>
    <button class="btn btn-gold">
        <i class="fas fa-plus me-2"></i> Add New Service
    </button>
</div>

<div class="row g-4">
    @foreach([
        ['name' => 'Silver Package', 'price' => '45', 'type' => 'Essential', 'icon' => 'fa-medal', 'color' => 'secondary'],
        ['name' => 'Gold Package', 'price' => '75', 'type' => 'Premium', 'icon' => 'fa-crown', 'color' => 'gold'],
        ['name' => 'Diamond Package', 'price' => '120', 'type' => 'Ultimate', 'icon' => 'fa-gem', 'color' => 'pink'],
        ['name' => 'Corporate Gala', 'price' => 'Custom', 'type' => 'Event', 'icon' => 'fa-building', 'color' => 'primary'],
        ['name' => 'Wedding Catering', 'price' => 'Custom', 'type' => 'Event', 'icon' => 'fa-heart', 'color' => 'danger']
    ] as $service)
    <div class="col-md-6 col-lg-4">
        <div class="card-premium p-4 h-100 d-flex flex-column">
            <div class="d-flex align-items-start justify-content-between mb-4">
                <div class="rounded-3 d-flex align-items-center justify-content-center bg-light" style="width: 60px; height: 60px;">
                    <i class="fas {{ $service['icon'] }} fs-3 text-{{ $service['color'] == 'gold' ? 'warning' : ($service['color'] == 'pink' ? 'danger' : $service['color']) }}"></i>
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-secondary p-0" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2 text-gold"></i> Edit</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-trash me-2 text-danger"></i> Delete</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="mb-4">
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small fw-bold text-uppercase tracking-wider mb-2">
                    {{ $service['type'] }}
                </span>
                <h4 class="fw-bold mb-0">{{ $service['name'] }}</h4>
            </div>

            <div class="mt-auto pt-4 border-top">
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <p class="text-secondary small text-uppercase fw-bold mb-1">Starting at</p>
                        <h3 class="fw-bold text-gold mb-0">
                            {{ is_numeric($service['price']) ? '$' . $service['price'] : $service['price'] }}
                            @if(is_numeric($service['price']))<span class="fs-6 text-secondary fw-normal">/person</span>@endif
                        </h3>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked style="width: 3em; height: 1.5em; cursor: pointer;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
