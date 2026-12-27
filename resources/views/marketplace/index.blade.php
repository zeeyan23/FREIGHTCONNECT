
@extends('layouts.marketplace')

@section('title', 'My Marketplace')

@section('content')

@php
    $marketplaceUser = Auth::guard('marketplace')->user();
    $isTradeMember = $marketplaceUser?->isTradeMember() ?? false;
@endphp

<div class="marketplace-dashboard">

    <div class="dashboard-header">
        <div>
            <h2>Welcome to Your Marketplace</h2>
            <p>Explore global trade opportunities and manage your business activities.</p>
        </div>
    </div>

    
    <div class="dashboard-cards">

        {{-- Buyer Requirements --}}
        @if ($isTradeMember)
            <a href="{{ route('marketplace.buyers') }}" class="dashboard-card">
        @else
            <div class="dashboard-card disabled-card">
        @endif

            <div class="dashboard-icon buyer-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div>
                <h4>Buyer Requirements</h4>
                <p>Explore purchasing requirements from global trade partners.</p>

                @unless ($isTradeMember)
                    <span class="membership-notice">
                        <i class="fa-solid fa-lock"></i>
                        Become a Trade Member to view requirements.
                    </span>
                @endunless
            </div>

            @if ($isTradeMember)
                <i class="fa-solid fa-arrow-right card-arrow"></i>
            @endif

        @if ($isTradeMember)
            </a>
        @else
            </div>
        @endif


        {{-- Seller Requirements --}}
        @if ($isTradeMember)
            <a href="{{ route('marketplace.seller') }}" class="dashboard-card">
        @else
            <div class="dashboard-card disabled-card">
        @endif

            <div class="dashboard-icon seller-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div>
                <h4>Seller Requirements</h4>
                <p>Discover supply offers and products from trade partners.</p>

                @unless ($isTradeMember)
                    <span class="membership-notice">
                        <i class="fa-solid fa-lock"></i>
                        Become a Trade Member to view requirements.
                    </span>
                @endunless
            </div>

            @if ($isTradeMember)
                <i class="fa-solid fa-arrow-right card-arrow"></i>
            @endif

        @if ($isTradeMember)
            </a>
        @else
            </div>
        @endif



        {{-- Submit Buyer Requirement --}}
        <a href="{{ route('marketplace.requirements.buyer.create') }}" class="dashboard-card">
            <div class="dashboard-icon buyer-icon">
                <i class="fa-solid fa-file-circle-plus"></i>
            </div>
            <div>
                <h4>Submit Buyer Requirement</h4>
                <p>Post a new purchase requirement and connect with potential suppliers.</p>
            </div>
            <i class="fa-solid fa-arrow-right card-arrow"></i>
        </a>

        {{-- Submit Seller Requirement --}}
        <a href="{{ route('marketplace.requirements.seller.create') }}" class="dashboard-card">
            <div class="dashboard-icon seller-icon">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <h4>Submit Seller Requirement</h4>
                <p>Post a new supply offer and connect with potential buyers.</p>
            </div>
            <i class="fa-solid fa-arrow-right card-arrow"></i>
        </a>


        {{-- My Requirements --}}
        <a href="{{ route('marketplace.my-requirements') }}" class="dashboard-card">
            <div class="dashboard-icon requirements-icon">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <div>
                <h4>My Requirements</h4>
                <p>View and manage your submitted buyer and seller requirements.</p>
            </div>
            <i class="fa-solid fa-arrow-right card-arrow"></i>
        </a>


        {{-- Messages & Chat --}}
        <div class="dashboard-card disabled-card">
            <div class="dashboard-icon chat-icon">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <h4>Messages & Chat</h4>
                <p>Communicate with your trade partners.</p>
                <span class="coming-soon">Coming Soon</span>
            </div>
        </div>

    </div>


</div>

@endsection

@push('styles')
<style>
    .marketplace-dashboard {
        padding: 5px 0;
    }

    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-header h2 {
        color: #172b50;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .dashboard-header p {
        color: #788797;
        font-size: 14px;
        margin: 0;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 24px;
        min-height: 145px;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        text-decoration: none;
        transition: .2s ease;
    }

    .dashboard-card:not(.disabled-card):hover {
        transform: translateY(-3px);
        border-color: #b8cce2;
        box-shadow: 0 8px 24px rgba(23, 63, 103, .08);
    }

    .dashboard-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .buyer-icon {
        background: #e8f1fc;
        color: #245b91;
    }

    .seller-icon {
        background: #e8f7f0;
        color: #16865d;
    }

    .requirements-icon {
        background: #fff3e5;
        color: #c47a20;
    }

    .chat-icon {
        background: #f0ebfc;
        color: #7652b5;
    }

    .dashboard-card h4 {
        color: #243b59;
        font-size: 16px;
        font-weight: 700;
        margin: 3px 0 8px;
    }

    .dashboard-card p {
        color: #8491a1;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .card-arrow {
        position: absolute;
        right: 20px;
        bottom: 20px;
        color: #9aa9b8;
        font-size: 13px;
    }

    .disabled-card {
        cursor: default;
        opacity: .8;
    }

    .coming-soon {
        display: inline-block;
        margin-top: 10px;
        color: #7652b5;
        font-size: 11px;
        font-weight: 700;
    }

    @media(max-width: 768px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }

        .dashboard-header h2 {
            font-size: 21px;
        }
    }
</style>
@endpush
