
@extends('layouts.marketplace')

@section('title', 'My Requirements')

@section('content')

@php
    $activeTab = request('tab', 'buyer') === 'seller' ? 'seller' : 'buyer';
@endphp

<div class="container-fluid">

    <div class="mb-4">
        <h2>My Requirements</h2>
        <p class="text-muted">
            Manage your submitted buyer and seller requirements.
        </p>
    </div>

    {{-- Requirement Tabs --}}
    <ul class="nav nav-tabs mb-4" id="requirementTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button
                class="nav-link {{ $activeTab === 'buyer' ? 'active' : '' }}"
                id="buyer-tab"
                data-bs-toggle="tab"
                data-bs-target="#buyer-requirements"
                type="button"
                role="tab"
                aria-controls="buyer-requirements"
                aria-selected="{{ $activeTab === 'buyer' ? 'true' : 'false' }}">

                <i class="fa-solid fa-cart-shopping me-2"></i>
                Buyer Requirements
                <span class="badge bg-secondary ms-1">
                    {{ $buyerRequirements->total() }}
                </span>
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button
                class="nav-link {{ $activeTab === 'seller' ? 'active' : '' }}"
                id="seller-tab"
                data-bs-toggle="tab"
                data-bs-target="#seller-requirements"
                type="button"
                role="tab"
                aria-controls="seller-requirements"
                aria-selected="{{ $activeTab === 'seller' ? 'true' : 'false' }}">

                <i class="fa-solid fa-boxes-stacked me-2"></i>
                Seller Requirements
                <span class="badge bg-secondary ms-1">
                    {{ $sellerRequirements->total() }}
                </span>
            </button>
        </li>

    </ul>

    <div class="tab-content" id="requirementTabsContent">

        {{-- Buyer Requirements --}}
        <div
            class="tab-pane fade {{ $activeTab === 'buyer' ? 'show active' : '' }}"
            id="buyer-requirements"
            role="tabpanel"
            aria-labelledby="buyer-tab">

            @if($buyerRequirements->count())

                <div class="row row-cols-1 row-cols-lg-2 g-4">

                    @foreach($buyerRequirements as $requirement)
                        <div class="col">
                            <x-marketplace.buyer-requirement-card
                                :requirement="$requirement"
                                :show-actions="false"
                            />
                        </div>
                    @endforeach

                </div>

                <div class="mt-4">
                    {{ $buyerRequirements->appends(['tab' => 'buyer'])->links() }}
                </div>

            @else

                <div class="text-center p-5 border rounded bg-white">
                    <i class="fa-solid fa-cart-shopping fa-2x text-muted mb-3"></i>

                    <h5>No Buyer Requirements Yet</h5>

                    <p class="text-muted">
                        You haven't submitted any buyer requirements.
                    </p>

                    <a href="{{ route('marketplace.requirements.buyer.create') }}" class="btn btn-primary">
                        Submit Buyer Requirement
                    </a>
                </div>

            @endif

        </div>

        {{-- Seller Requirements --}}
        <div
            class="tab-pane fade {{ $activeTab === 'seller' ? 'show active' : '' }}"
            id="seller-requirements"
            role="tabpanel"
            aria-labelledby="seller-tab">

            @if($sellerRequirements->count())

                <div class="row row-cols-1 row-cols-lg-2 g-4">

                    @foreach($sellerRequirements as $requirement)
                        <div class="col">
                            <x-marketplace.seller-requirement-card
                                :requirement="$requirement"
                                :show-actions="false"
                            />
                        </div>
                    @endforeach

                </div>

                <div class="mt-4">
                    {{ $sellerRequirements->appends(['tab' => 'seller'])->links() }}
                </div>

            @else

                <div class="text-center p-5 border rounded bg-white">
                    <i class="fa-solid fa-boxes-stacked fa-2x text-muted mb-3"></i>

                    <h5>No Seller Requirements Yet</h5>

                    <p class="text-muted">
                        You haven't submitted any seller requirements.
                    </p>

                    <a href="{{ route('marketplace.requirements.seller.create') }}" class="btn btn-primary">
                        Submit Seller Requirement
                    </a>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection
