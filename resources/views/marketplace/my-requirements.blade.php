
@extends('layouts.marketplace')

@section('title', 'My Requirements')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2>My Requirements</h2>
        <p class="text-muted">
            Manage the buyer and seller requirements you have submitted.
        </p>
    </div>

    {{-- Buyer Requirements --}}
    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Buyer Requirements</h4>
            <span class="text-muted">
                {{ $buyerRequirements->total() }} Requirements
            </span>
        </div>

        @if($buyerRequirements->count())

            <div class="buyer-marketplace-grid">

                @foreach($buyerRequirements as $requirement)
                    <x-marketplace.buyer-requirement-card
                        :requirement="$requirement"
                        :show-actions="false"
                    />
                @endforeach

            </div>

            <div class="mt-4">
                {{ $buyerRequirements->links() }}
            </div>

        @else

            <div class="text-center p-5 border rounded">
                <h5>No Buyer Requirements Yet</h5>
                <p class="text-muted">
                    You haven't submitted any buyer requirements.
                </p>
                <a href="{{ route('search.buyers') }}" class="btn btn-primary">
                    Submit Buyer Requirement
                </a>
            </div>

        @endif

    </section>

    <hr class="my-5">

    {{-- Seller Requirements --}}
    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Seller Requirements</h4>
            <span class="text-muted">
                {{ $sellerRequirements->total() }} Requirements
            </span>
        </div>

        @if($sellerRequirements->count())

            <div class="seller-marketplace-grid">

                @foreach($sellerRequirements as $requirement)
                    <x-marketplace.seller-requirement-card
                        :requirement="$requirement"
                        :show-actions="false"
                    />
                @endforeach

            </div>

            <div class="mt-4">
                {{ $sellerRequirements->links() }}
            </div>

        @else

            <div class="text-center p-5 border rounded">
                <h5>No Seller Requirements Yet</h5>
                <p class="text-muted">
                    You haven't submitted any seller requirements.
                </p>
                <a href="{{ route('search.suppliers') }}" class="btn btn-primary">
                    Submit Seller Requirement
                </a>
            </div>

        @endif

    </section>

</div>

@endsection
