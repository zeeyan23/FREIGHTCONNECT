
@extends('layouts.marketplace')

@section('title', 'Seller Requirements')

@section('content')

<div class="seller-marketplace-header">
    <div>
        <h2>Seller Requirements</h2>
        <p>Explore supply offers from global trade partners.</p>
    </div>

    <div class="seller-total-count">
        {{ $requirements->total() }} Requirements
    </div>
</div>

<div class="seller-marketplace-grid">

    @forelse($requirements as $requirement)

        <x-marketplace.seller-requirement-card
            :requirement="$requirement"
        />

    @empty

        <div class="seller-empty-state">
            <h4>No Seller Requirements Yet</h4>
            <p>New seller requirements will appear here.</p>
        </div>

    @endforelse

</div>

<div class="mt-4">
    {{ $requirements->links() }}
</div>

@endsection

@push('styles')
<style>
    .seller-marketplace-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 25px;
    }

    .seller-marketplace-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: #172b50;
        margin-bottom: 5px;
    }

    .seller-marketplace-header p {
        font-size: 13px;
        color: #788797;
        margin: 0;
    }

    .seller-total-count {
        background: #e6effa;
        color: #214e80;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .seller-marketplace-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .seller-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 65px 20px;
        background: white;
        border: 1px solid #e8edf2;
        border-radius: 12px;
    }

    .seller-empty-state h4 {
        font-size: 17px;
        font-weight: 700;
        color: #243b59;
    }

    .seller-empty-state p {
        font-size: 13px;
        color: #8491a1;
    }

    @media(max-width: 1100px) {
        .seller-marketplace-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 575px) {
        .seller-marketplace-header h2 {
            font-size: 19px;
        }
    }
</style>
@endpush
