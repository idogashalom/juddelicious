@extends('layouts.admin')

@section('title', 'Analytics')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="text-secondary small fw-bold text-uppercase mb-3">Total Visits</h6>
            <div class="d-flex align-items-end mb-3">
                <h2 class="fw-bold mb-0 me-3">45.2k</h2>
                <span class="text-success small fw-bold mb-1"><i class="fas fa-arrow-up me-1"></i> 15%</span>
            </div>
            <div class="progress rounded-pill" style="height: 6px; background: rgba(227, 160, 52, 0.1);">
                <div class="progress-bar bg-gold rounded-pill" style="width: 70%;"></div>
            </div>
            <p class="text-secondary smaller mt-3 mb-0">Compared to 38.4k last month</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="text-secondary small fw-bold text-uppercase mb-3">Bounce Rate</h6>
            <div class="d-flex align-items-end mb-3">
                <h2 class="fw-bold mb-0 me-3">24.8%</h2>
                <span class="text-danger small fw-bold mb-1"><i class="fas fa-arrow-down me-1"></i> 2.4%</span>
            </div>
            <div class="progress rounded-pill" style="height: 6px; background: rgba(176, 176, 176, 0.1);">
                <div class="progress-bar bg-secondary rounded-pill" style="width: 24.8%;"></div>
            </div>
            <p class="text-secondary smaller mt-3 mb-0">Good: Lower than site average</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="text-secondary small fw-bold text-uppercase mb-3">Avg. Order Value</h6>
            <div class="d-flex align-items-end mb-3">
                <h2 class="fw-bold mb-0 me-3">₦64,500</h2>
                <span class="text-success small fw-bold mb-1"><i class="fas fa-arrow-up me-1"></i> 5.2%</span>
            </div>
            <div class="progress rounded-pill" style="height: 6px; background: rgba(255, 77, 77, 0.1);">
                <div class="progress-bar bg-danger rounded-pill" style="width: 65%;"></div>
            </div>
            <p class="text-secondary smaller mt-3 mb-0">Peak performance during dinner</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-premium p-4 h-100 border-0 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Sales Performance</h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-gold active px-3">Monthly</button>
                    <button class="btn btn-outline-gold px-3">Yearly</button>
                </div>
            </div>
            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height: 380px; border: 2px dashed #e9ecef;">
                <div class="text-center text-secondary">
                    <div class="bg-white p-3 rounded-circle shadow-sm mb-3 d-inline-block">
                        <i class="fas fa-chart-area fs-2 text-gold"></i>
                    </div>
                    <p class="fw-bold mb-0">Revenue Analytics</p>
                    <p class="small">Interactive chart module</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-premium p-4 h-100 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4">Top Categories</h5>
            <div class="vstack gap-4">
                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold small">Steaks & Grills</span>
                        <span class="text-gold small fw-bold">45%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-gold rounded-pill shadow-sm" style="width: 45%;"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold small">Gourmet Burgers</span>
                        <span class="text-danger small fw-bold">30%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-danger rounded-pill shadow-sm" style="width: 30%;"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold small">Pastry & Desserts</span>
                        <span class="text-secondary small fw-bold">15%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-secondary rounded-pill shadow-sm" style="width: 15%;"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold small">Beverages</span>
                        <span class="text-info small fw-bold">10%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-info rounded-pill shadow-sm" style="width: 10%;"></div>
                    </div>
                </div>
            </div>
            <div class="mt-auto pt-4">
                <div class="bg-light p-3 rounded-3 border-start border-4 border-gold">
                    <p class="small mb-0 text-secondary italic">"Steaks remain your top performing category for 3 consecutive months."</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
