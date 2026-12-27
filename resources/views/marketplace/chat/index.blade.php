
@extends('layouts.marketplace')

@section('title', 'My Chats')

@push('styles')
<style>
    .chats-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .chats-heading {
        margin-bottom: 25px;
    }

    .chats-heading h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #172b4d;
    }

    .chats-heading p {
        color: #7b8798;
        margin: 0;
        font-size: 14px;
    }

    .chats-container {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        overflow: hidden;
    }

    .chats-list {
        display: flex;
        flex-direction: column;
    }

    .chat-list-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 22px;
        text-decoration: none;
        border-bottom: 1px solid #edf0f4;
        transition: background .2s ease;
    }

    .chat-list-item:last-child {
        border-bottom: none;
    }

    .chat-list-item:hover {
        background: #f8fafc;
    }

    .chat-avatar {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1fb;
        color: #245b9e;
        font-size: 19px;
    }

    .chat-list-content {
        flex: 1;
        min-width: 0;
    }

    .chat-list-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 5px;
    }

    .chat-list-name {
        color: #172b4d;
        font-size: 15px;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-list-date {
        color: #9aa4b2;
        font-size: 12px;
        white-space: nowrap;
    }

    .chat-list-preview {
        color: #7b8798;
        font-size: 13px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        margin-bottom: 7px;
    }

    .chat-list-meta {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chat-type-badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        background: #eef4fb;
        color: #35649b;
        font-size: 11px;
        font-weight: 600;
    }

    .chat-deal-badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        background: #f1f3f5;
        color: #687385;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .chat-list-arrow {
        color: #aab3bf;
        font-size: 14px;
    }

    .chats-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .chats-empty i {
        font-size: 42px;
        color: #b7c3d1;
        margin-bottom: 18px;
    }

    .chats-empty h4 {
        color: #26374d;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .chats-empty p {
        color: #8a96a5;
        font-size: 14px;
        margin-bottom: 0;
    }

    .chats-pagination {
        padding: 18px 22px;
        border-top: 1px solid #edf0f4;
    }

    @media (max-width: 576px) {
        .chat-list-item {
            padding: 15px;
            gap: 11px;
        }

        .chat-avatar {
            width: 42px;
            height: 42px;
        }

        .chat-list-name {
            font-size: 14px;
        }

        .chat-list-date {
            font-size: 10px;
        }

        .chat-list-preview {
            font-size: 12px;
        }

        .chats-heading h2 {
            font-size: 21px;
        }
    }


    /* Chat Filters */
    .chats-filters {
        margin-bottom: 18px;
        padding: 16px 18px;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
    }

    .chats-filters form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-label {
        color: #526176;
        font-size: 12px;
        font-weight: 700;
    }

    .filter-options {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filter-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 13px;
        border: 1px solid #e3e9f0;
        border-radius: 20px;
        background: #fff;
        color: #627086;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: all .2s ease;
    }

    .filter-chip:hover {
        background: #f3f7fc;
        border-color: #b9cce2;
        color: #245b9e;
    }

    .filter-chip.active {
        background: #245b9e;
        border-color: #245b9e;
        color: #fff;
    }

    .clear-filters {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        color: #c04b4b;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .clear-filters:hover {
        color: #963535;
    }

    @media (max-width: 576px) {
        .chats-filters {
            padding: 14px;
        }

        .filter-options {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 5px;
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
        }

        .filter-chip {
            flex-shrink: 0;
        }
    }

</style>
@endpush

@section('content')

<div class="chats-page">

    <div class="chats-heading">
        <h2>My Chats</h2>
        <p>View and manage your marketplace conversations.</p>
    </div>


    <div class="chats-filters">

        <form method="GET" action="{{ route('marketplace.chats.index') }}">

            <div class="filter-group">
                <span class="filter-label">Deal Status</span>

                <div class="filter-options">
                    @php
                        $statuses = [
                            'pending' => 'Pending',
                            'awaiting_confirmation' => 'Awaiting Confirmation',
                            'accepted' => 'Accepted',
                            'rejected' => 'Rejected',
                            'cancelled' => 'Cancelled',
                        ];
                    @endphp

                    <a href="{{ route('marketplace.chats.index', array_filter([
                        'type' => $typeFilter,
                    ])) }}"
                    class="filter-chip {{ !$statusFilter ? 'active' : '' }}">
                        All
                    </a>

                    @foreach($statuses as $value => $label)
                        <button type="submit"
                                name="status"
                                value="{{ $value }}"
                                class="filter-chip {{ $statusFilter === $value ? 'active' : '' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="filter-group">
                <span class="filter-label">Requirement Type</span>

                <div class="filter-options">

                    <button type="submit"
                            name="type"
                            value=""
                            class="filter-chip {{ !$typeFilter ? 'active' : '' }}">
                        All
                    </button>

                    <button type="submit"
                            name="type"
                            value="buyer"
                            class="filter-chip {{ $typeFilter === 'buyer' ? 'active' : '' }}">
                        Buyer
                    </button>

                    <button type="submit"
                            name="type"
                            value="seller"
                            class="filter-chip {{ $typeFilter === 'seller' ? 'active' : '' }}">
                        Seller
                    </button>

                </div>
            </div>

            @if($statusFilter || $typeFilter)
                <a href="{{ route('marketplace.chats.index') }}"
                class="clear-filters">
                    <i class="fa-solid fa-xmark"></i>
                    Clear filters
                </a>
            @endif

        </form>

    </div>

    <div class="chats-container">

        @if($conversations->isNotEmpty())

            <div class="chats-list">

                @foreach($conversations as $conversation)

                    @php
                        $currentUserId = (int) auth('marketplace')->id();

                        $otherParticipant = $currentUserId === (int) $conversation->user_one_id
                            ? $conversation->userTwo
                            : $conversation->userOne;

                        $latestMessage = $conversation->latestMessage;

                        $matchingRequirements = $conversation->requirements
                            ->filter(function ($requirement) use ($statusFilter, $typeFilter) {
                                return (!$statusFilter || $requirement->deal_status === $statusFilter)
                                    && (!$typeFilter || $requirement->requirement_type === $typeFilter);
                            });

                        $latestRequirement = ($statusFilter || $typeFilter)
                            ? $matchingRequirements->sortByDesc('id')->first()
                            : $conversation->requirements->sortByDesc('id')->first();

                        $requirementType = $latestRequirement?->requirement_type
                            ?? $conversation->requirement_type;

                        $lastActivity = $latestMessage?->created_at
                            ?? $conversation->updated_at;
                    @endphp

                    <a href="{{ route('marketplace.chat.show', $conversation) }}"
                       class="chat-list-item">

                        <div class="chat-avatar">
                            <i class="fa-solid fa-building"></i>
                        </div>

                        <div class="chat-list-content">

                            <div class="chat-list-top">

                                <div class="chat-list-name">
                                    {{ $otherParticipant?->name ?? 'Marketplace User' }}
                                </div>

                                <span class="chat-list-date">
                                    {{ $lastActivity?->format('d M Y, h:i A') }}
                                </span>

                            </div>

                            <div class="chat-list-preview">

                                @if($latestMessage)

                                    @if((int) $latestMessage->sender_id === $currentUserId)
                                        You:
                                    @endif

                                    {{ $latestMessage->message ?: 'Sent an attachment' }}

                                @else

                                    No messages yet. Start the conversation.

                                @endif

                            </div>

                            <div class="chat-list-meta">

                                <span class="chat-type-badge">
                                    {{ ucfirst($requirementType) }} Requirement
                                </span>

                                <span class="chat-deal-badge">
                                    {{ $latestRequirement?->deal_status
                                        ?? $conversation->deal_status }}
                                </span>

                            </div>

                        </div>

                        <div class="chat-list-arrow">
                            <i class="fa-solid fa-chevron-right"></i>
                        </div>

                    </a>

                @endforeach

            </div>

            @if($conversations->hasPages())
                <div class="chats-pagination">
                    {{ $conversations->links() }}
                </div>
            @endif

        @else

            <div class="chats-empty">
                <i class="fa-regular fa-comments"></i>

                <h4>No conversations yet</h4>

                <p>
                    When you enquire about a marketplace requirement,
                    your conversations will appear here.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
