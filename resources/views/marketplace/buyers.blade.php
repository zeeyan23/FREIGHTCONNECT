
@extends('layouts.marketplace')

@section('title', 'Buyer Requirements')

@section('content')

<div class="buyer-marketplace-header">
    <div>
        <h2>Purchase Requirements</h2>
        <p>Explore purchasing requirements from global trade partners.</p>
    </div>

    <div class="buyer-total-count">
        {{ $requirements->total() }} Requirements
    </div>
</div>

<div class="buyer-marketplace-grid">

    @forelse($requirements as $requirement)

        <x-marketplace.buyer-requirement-card
            :requirement="$requirement"
        />

    @empty

        <div class="buyer-empty-state">
            <h4>No Buyer Requirements Yet</h4>
            <p>New purchase requirements will appear here.</p>
        </div>

    @endforelse

</div>

<div class="mt-4">
    {{ $requirements->links() }}
</div>

@endsection

@push('styles')
<style>
    .buyer-marketplace-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 25px;
    }

    .buyer-marketplace-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: #172b50;
        margin-bottom: 5px;
    }

    .buyer-marketplace-header p {
        color: #788797;
        font-size: 13px;
        margin: 0;
    }

    .buyer-total-count {
        background: #e6effa;
        color: #214e80;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .buyer-marketplace-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .buyer-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 65px 20px;
        background: white;
        border: 1px solid #e8edf2;
        border-radius: 12px;
    }

    .buyer-empty-state h4 {
        font-size: 17px;
        font-weight: 700;
        color: #243b59;
    }

    .buyer-empty-state p {
        font-size: 13px;
        color: #8491a1;
    }

    @media(max-width: 1100px) {
        .buyer-marketplace-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 575px) {
        .buyer-marketplace-header {
            align-items: flex-start;
        }

        .buyer-marketplace-header h2 {
            font-size: 19px;
        }
    }
</style>
@endpush
