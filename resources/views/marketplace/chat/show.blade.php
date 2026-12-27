
@extends('layouts.marketplace')

@section('title', 'Conversation')

@push('styles')
<style>

/* =========================================
   CHAT PAGE LAYOUT
========================================= */

.chat-page,
.chat-page * {
    box-sizing: border-box;
}

.chat-page {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 290px);
    gap: 20px;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    min-height: 650px;
    color: #1e293b;
}

.chat-main,
.chat-info {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    min-width: 0;
    max-width: 100%;
}

.chat-main {
    width: 100%;
    overflow: hidden;
}

.chat-info {
    width: 100%;
    height: fit-content;
    padding: 20px;
    overflow-wrap: anywhere;
}

/* =========================================
   CHAT HEADER
========================================= */

.chat-header {
    padding: 18px 22px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-width: 0;
}

.chat-header > div {
    min-width: 0;
    overflow-wrap: anywhere;
}

.chat-header h2 {
    font-size: 17px;
    font-weight: 700;
    margin: 0 0 4px;
    overflow-wrap: anywhere;
}

.chat-header p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.chat-status {
    flex-shrink: 0;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 11px;
    border-radius: 20px;
    background: #f1f5f9;
    color: #475569;
    text-transform: capitalize;
    white-space: nowrap;
}

/* =========================================
   MESSAGES
========================================= */

.chat-messages {
    padding: 24px;
    min-height: 420px;
    max-height: 560px;
    overflow-y: auto;
    overflow-x: hidden;
    background: #f8fafc;
    width: 100%;
    min-width: 0;
}

.chat-message {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
    width: fit-content;
    max-width: 75%;
    min-width: 0;
}

.chat-message.mine {
    margin-left: auto;
    align-items: flex-end;
}

.chat-message.theirs {
    margin-right: auto;
    align-items: flex-start;
}

.message-sender {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 5px;
}

.message-bubble {
    max-width: 100%;
    min-width: 0;
    padding: 11px 15px;
    border-radius: 13px;
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: anywhere;
    word-break: break-word;
    background: #fff;
    border: 1px solid #e2e8f0;
}

.mine .message-bubble {
    background: #eaf2ff;
    border-color: #d5e5ff;
}

.message-time {
    font-size: 10px;
    color: #94a3b8;
    margin-top: 5px;
}

/* =========================================
   ATTACHMENTS
========================================= */


.message-attachment {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    max-width: 100%;
    padding: 10px 14px;
    margin-top: 8px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 10px;
    color: inherit;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.05);
    transition: background 0.2s ease, border-color 0.2s ease;
    overflow-wrap: anywhere;
}

.message-attachment:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.3);
    color: inherit;
}

.message-attachment span {
    min-width: 0;
    overflow-wrap: anywhere;
}

.message-attachment i:last-child {
    flex-shrink: 0;
    opacity: 0.7;
}

.selected-attachment-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    max-width: 100%;
    padding: 6px 9px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
}

.selected-attachment-name {
    display: block;
    min-width: 0;
    max-width: 220px;
    padding: 0;
    border: 0;
    background: transparent;
    color: inherit;
    font-size: 12px;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.remove-selected-attachment {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 20px;
    width: 20px;
    height: 20px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    color: inherit;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
}

.remove-selected-attachment:hover {
    background: rgba(220, 53, 69, 0.2);
    color: #dc3545;
}

/* =========================================
   MESSAGE COMPOSER
========================================= */

.chat-composer {
    padding: 16px 20px;
    border-top: 1px solid #e2e8f0;
    background: #fff;
    min-width: 0;
    max-width: 100%;
}

.chat-composer textarea {
    display: block;
    width: 100%;
    max-width: 100%;
    min-height: 75px;
    resize: vertical;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    padding: 12px;
    font-size: 14px;
    outline: none;
}

.chat-composer textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.08);
}

.composer-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    gap: 10px;
    flex-wrap: wrap;
}

.attachment-input {
    display: none;
}

.attach-button {
    cursor: pointer;
    color: #475569;
    font-size: 13px;
}

.send-button {
    border: none;
    border-radius: 8px;
    padding: 9px 18px;
    color: #fff;
    background: #2563eb;
    font-size: 13px;
    font-weight: 600;
}

/* =========================================
   REQUIREMENT INFORMATION
========================================= */

.chat-info h3 {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 16px;
    overflow-wrap: anywhere;
}

.requirement-type {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.requirement-product {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 15px;
    overflow-wrap: anywhere;
}

.requirement-detail {
    padding: 10px 0;
    border-bottom: 1px solid #f1f5f9;
    min-width: 0;
}

.requirement-detail small {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 3px;
}

.requirement-detail strong {
    display: block;
    font-size: 13px;
    font-weight: 600;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* =========================================
   COMPANY INFORMATION
========================================= */

.company-section {
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid #e2e8f0;
    min-width: 0;
}

.requirement-company-logo {
    width: 48px;
    height: 48px;
    object-fit: contain;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    margin-bottom: 10px;
}

/* =========================================
   DEAL ACTIONS
========================================= */

.deal-actions {
    padding-top: 18px;
}

.deal-actions p {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 10px;
}

.deal-actions button {
    width: 100%;
    max-width: 100%;
    padding: 9px;
    border-radius: 7px;
    margin-top: 7px;
    font-size: 12px;
    font-weight: 600;
}

.enquiry-detail{
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid #e2e8f0;
}

.enquiry-detail p {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 10px;
}

.enquiry-detail button {
    width: 100%;
    max-width: 100%;
    padding: 9px;
    border-radius: 7px;
    margin-top: 7px;
    font-size: 12px;
    font-weight: 600;
}


.deal-accept {
    background: #16a34a;
    color: #fff;
    border: none;
}

.deal-reject {
    background: #fff;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.deal-cancel {
    background: #fff;
    color: #475569;
    border: 1px solid #cbd5e1;
}

/* =========================================
   EMPTY MESSAGES
========================================= */

.empty-messages {
    text-align: center;
    padding: 100px 20px;
    color: #94a3b8;
    font-size: 13px;
}

/* =========================================
   TABLET
========================================= */

@media (max-width: 1100px) {
    .chat-page {
        grid-template-columns: minmax(0, 1fr) 260px;
        gap: 15px;
    }

    .chat-messages {
        padding: 18px;
    }
}

/* =========================================
   MOBILE / TABLET STACKING
========================================= */

@media (max-width: 992px) {
    .chat-page {
        grid-template-columns: minmax(0, 1fr);
        gap: 15px;
    }

    .chat-info {
        order: -1;
    }

    .chat-main,
    .chat-info {
        width: 100%;
    }
}

/* =========================================
   SMALL MOBILE
========================================= */

@media (max-width: 576px) {
    .chat-page {
        gap: 12px;
    }

    .chat-messages {
        padding: 15px;
        min-height: 350px;
    }

    .chat-message {
        max-width: 90%;
    }

    .chat-header {
        padding: 15px;
    }

    .chat-info {
        padding: 16px;
    }

    .chat-composer {
        padding: 14px;
    }

    .composer-actions {
        align-items: flex-start;
    }

    .send-button {
        padding: 9px 14px;
    }

    .empty-messages {
        padding: 70px 15px;
    }
}

</style>
@endpush

@section('content')


@php
    $isOwner = (int) auth('marketplace')->id() ===
        (int) $activeConversationRequirement->requirement_owner_id;

    $otherParticipant = (int) auth('marketplace')->id() ===
        (int) $conversation->user_one_id
            ? $conversation->userTwo
            : $conversation->userOne;

    $isBuyerRequirement = $activeConversationRequirement->requirement_type === 'buyer';

    $dealStatus = $activeConversationRequirement->deal_status;

    $quantity = $isBuyerRequirement
        ? $requirement->required_quantity
        : $requirement->available_quantity;

    $firstCountry = $isBuyerRequirement
        ? $requirement->country_of_origin
        : $requirement->origin_country;

    $secondCountry = $isBuyerRequirement
        ? $requirement->country_of_supply
        : $requirement->destination_country;

    $otherFields = $requirement->looking_for;

    $logoUrl = $requirement->company_logo
        ? route('company.logo', ['filename' => basename($requirement->company_logo)])
        : null;
@endphp



<div class="chat-page">

    {{-- Main Conversation --}}
    <section class="chat-main">

        <div class="chat-header">
            <div>
                <h2>{{ $otherCompanyName ?? 'Marketplace User' }}</h2>
                <p>
                    {{ ucfirst($activeConversationRequirement->requirement_type) }} requirement conversation
                </p>
            </div>

            <span class="chat-status">
                {{ ucfirst($dealStatus) }}
            </span>
        </div>

        {{-- Messages --}}
        <div class="chat-messages" id="chatMessages">

            @forelse($conversation->messages as $message)

                @php
                    $isMine = (int) $message->sender_id === (int) auth('marketplace')->id();
                @endphp

                <div class="chat-message {{ $isMine ? 'mine' : 'theirs' }}">

                    <span class="message-sender">
                        {{ $isMine ? 'You' : ($otherCompanyName ?? 'Marketplace User') }}
                    </span>

                    <div class="message-bubble">

                        @if($message->message)
                            {{ $message->message }}
                        @endif

                        @foreach($message->attachments as $attachment)
                            <!-- <div class="message-attachment">   -->
                                <a
                                    href="{{ route('marketplace.chat.attachments.download', [
                                        'conversation' => $conversation->id,
                                        'attachment' => $attachment->id,
                                    ]) }}"
                                    class="message-attachment"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <i class="fa-solid fa-file-arrow-down"></i>

                                    <span>{{ $attachment->original_name }}</span>

                                    <i class="fa-solid fa-download"></i>
                                </a>

                            <!-- </div> -->
                        @endforeach

                    </div>

                    <time class="message-time local-time"
                        datetime="{{ $message->created_at->toISOString() }}">
                        {{ $message->created_at->format('d M Y, h:i A') }}
                    </time>

                </div>

            @empty

                <div class="empty-messages">
                    <i class="fa-regular fa-comments fa-2x mb-3"></i>
                    <p>No messages yet. Start the conversation.</p>
                </div>

            @endforelse

        </div>

        
        {{-- Message Composer --}}

        @if(in_array($dealStatus, ['rejected', 'cancelled'], true))
            <div class="alert alert-secondary m-3 mb-0">
                <i class="fa-solid fa-lock me-2"></i>
                This conversation is closed because the deal was
                {{ $dealStatus === 'rejected' ? 'rejected' : 'cancelled' }}.
                You can still view your previous messages.
            </div>
        @endif

        <form
            action="{{ route('marketplace.chat.messages.store', $conversation) }}"
            method="POST"
            enctype="multipart/form-data"
            class="chat-composer"
        >
            @csrf

            <textarea
                name="message"
                placeholder="{{ in_array($dealStatus, ['rejected', 'cancelled'], true) ? 'Messaging is disabled for this conversation.' : 'Write your message...' }}"
                rows="2"
                maxlength="5000"
                @disabled(in_array($dealStatus, ['rejected', 'cancelled'], true))
            >{{ old('message') }}</textarea>

            <div class="composer-actions">

                <label class="attach-button {{ in_array($dealStatus, ['rejected', 'cancelled'], true) ? 'is-disabled' : '' }}">
                    <i class="fa-solid fa-paperclip"></i>
                    Attach files

                    <input
                        type="file"
                        name="attachments[]"
                        class="attachment-input"
                        multiple
                        accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx"
                        @disabled(in_array($dealStatus, ['rejected', 'cancelled'], true))
                    >
                </label>
                <div class="selected-attachment-names" id="selectedAttachmentNames" aria-live="polite"></div>

                <button
                    type="submit"
                    class="send-button"
                    @disabled(in_array($dealStatus, ['rejected', 'cancelled'], true))
                >
                    <i class="fa-solid fa-paper-plane"></i>
                    Send
                </button>

            </div>

            @error('message')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            @error('attachments')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            @error('attachments.*')
                <small class="text-danger">{{ $message }}</small>
            @enderror

        </form>


    </section>


    {{-- Requirement Information --}}
    <aside class="chat-info">

    {{-- Deal Actions: Requirement Owner Only --}}

    @if($isOwner)

        <div class="deal-actions">

            <h3>Deal Actions</h3>

            @if($dealStatus === 'pending')

                <p>Review this enquiry and respond to the proposed deal.</p>

                <form method="POST"
                    action="{{ route('marketplace.chat.accept', [
                        'conversation' => $conversation->id,
                        'conversationRequirement' => $activeConversationRequirement->id,
                    ]) }}">
                    @csrf

                    <button type="submit" class="deal-accept">
                        Accept Deal
                    </button>
                </form>

                <form method="POST"
                    action="{{ route('marketplace.chat.reject', [
                        'conversation' => $conversation->id,
                        'conversationRequirement' => $activeConversationRequirement->id,
                    ]) }}">
                    @csrf

                    <button type="submit" class="deal-reject">
                        Reject Deal
                    </button>
                </form>

            @elseif($dealStatus === 'accepted')

                <p>You have accepted this deal.</p>

                <form
                    action="{{ route('marketplace.chat.cancel', [
                        $conversation,
                        $activeConversationRequirement
                    ]) }}"
                    method="POST"
                    onsubmit="return confirm('Send a cancellation request to the other participant?');"
                >
                    @csrf

                    <button type="submit" class="deal-cancel">
                        Request Deal Cancellation
                    </button>
                </form>

            @elseif($dealStatus === 'cancellation_pending')

                <p class="deal-waiting">
                    Your cancellation request has been sent. Waiting for the other participant's confirmation.
                </p>

            @elseif($dealStatus === 'rejected')

                <p>This deal has been rejected.</p>

            @elseif($dealStatus === 'cancelled')

                <p>This deal has been cancelled.</p>

            @elseif($dealStatus === 'awaiting_confirmation')

                <p>
                    You accepted this proposal. Waiting for the other participant to confirm.
                </p>

            @endif

            <small class="text-muted d-block mt-2">
                Accepting this proposal requires confirmation from the other participant.
            </small>

        </div>

    @endif


{{-- Cancellation Confirmation: Other Participant Only --}}

@if(!$isOwner && $dealStatus === 'cancellation_pending')

    <div class="deal-actions">

        <h3>Cancellation Request</h3>

        <p>
            The requirement owner has requested to cancel this deal.
            Please confirm whether you agree.
        </p>

        <div class="deal-actions-buttons">

            <form
                action="{{ route('marketplace.chat.confirm-cancellation', [
                    $conversation,
                    $activeConversationRequirement
                ]) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you agree to cancel this deal?');"
            >
                @csrf

                <button type="submit" class="deal-accept">
                    Confirm Cancellation
                </button>
            </form>

            <form
                action="{{ route('marketplace.chat.decline-cancellation', [
                    $conversation,
                    $activeConversationRequirement
                ]) }}"
                method="POST"
                onsubmit="return confirm('Do you want to decline this cancellation request?');"
            >
                @csrf

                <button type="submit" class="deal-reject">
                    Decline Cancellation
                </button>
            </form>

        </div>

    </div>

@endif


        {{-- Deal Confirmation: Non-Owner Only --}}
        @if(!$isOwner && $dealStatus === 'awaiting_confirmation')

            <div class="deal-actions">
                <h3>Confirm Deal</h3>

                <p>
                    The requirement owner has accepted your proposal.
                    Confirm below to finalize the deal.
                </p>

                <form method="POST"
                    action="{{ route('marketplace.chat.confirm', [
                        'conversation' => $conversation->id,
                        'conversationRequirement' => $activeConversationRequirement->id,
                    ]) }}">
                    @csrf

                    <button type="submit" class="deal-accept">
                        Confirm Deal
                    </button>
                </form>
            </div>

        @endif

        <div class="enquiry-detail">
            <h3>Enquiry Details</h3>

            <span class="requirement-type">
                {{ $isBuyerRequirement ? 'Buyer Requirement' : 'Seller Requirement' }}
            </span>

            <div class="requirement-product">
                {{ $requirement->product_commodity }}
            </div>

            <div class="requirement-detail">
                <small>Specifications</small>
                <strong>
                    {{ $requirement->product_specifications ?: 'Not specified' }}
                </strong>
            </div>

            @if($otherFields)
                <div class="requirement-detail">
                    <small>Looking For</small>
                    <strong>
                        {{ is_array($otherFields) ? implode(', ', $otherFields) : $otherFields }}
                    </strong>
                </div>
            @endif

            <div class="requirement-detail">
                <small>{{ $isBuyerRequirement ? 'Required Quantity' : 'Available Quantity' }}</small>
                <strong>
                    {{ $quantity ?: 'Not specified' }}
                    {{ $requirement->unit_of_measurement }}
                </strong>
            </div>

            <div class="requirement-detail">
                <small>{{ $isBuyerRequirement ? 'Country of Origin' : 'Origin Country' }}</small>
                <strong>{{ $firstCountry ?: 'Not specified' }}</strong>
            </div>

            <div class="requirement-detail">
                <small>{{ $isBuyerRequirement ? 'Country of Supply' : 'Destination Country' }}</small>
                <strong>{{ $secondCountry ?: 'Not specified' }}</strong>
            </div>

            @if($requirement->additional_requirements)
                <div class="requirement-detail">
                    <small>Additional Requirements</small>
                    <strong>{{ $requirement->additional_requirements }}</strong>
                </div>
            @endif
        </div>

        {{-- Company Information --}}
        @if($canViewCompanyDetails)

            <div class="company-section">

                <h3>Company Information</h3>

                @if($logoUrl)
                    <img
                        src="{{ $logoUrl }}"
                        alt="Company Logo"
                        class="requirement-company-logo"
                    >
                @endif

                <div class="requirement-detail">
                    <small>Company Name</small>
                    <strong>{{ $requirement->company_name ?: 'Not provided' }}</strong>
                </div>

                <div class="requirement-detail">
                    <small>Contact Person</small>
                    <strong>{{ $requirement->contact_person_name ?: 'Not provided' }}</strong>
                </div>

                <div class="requirement-detail">
                    <small>Location</small>
                    <strong>
                        {{ collect([$requirement->city, $requirement->country])->filter()->implode(', ') ?: 'Not provided' }}
                    </strong>
                </div>

                @if($requirement->company_website)
                    <div class="requirement-detail">
                        <small>Website</small>
                        <strong>
                            <a href="{{ $requirement->company_website }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Visit Website
                            </a>
                        </strong>
                    </div>
                @endif

            </div>

        @endif

    </aside>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatMessages = document.getElementById('chatMessages');

        const fileInput = document.querySelector('.attachment-input');
        const fileNamesContainer = document.getElementById('selectedAttachmentNames');

        if (!fileInput || !fileNamesContainer) return;

        let selectedFiles = [];

        function updateFileInput() {
            const dataTransfer = new DataTransfer();

            selectedFiles.forEach(function (file) {
                dataTransfer.items.add(file);
            });

            fileInput.files = dataTransfer.files;
        }

        function renderSelectedFiles() {
            fileNamesContainer.replaceChildren();

            selectedFiles.forEach(function (file, index) {
                const item = document.createElement('div');
                item.className = 'selected-attachment-item';

                const name = document.createElement('span');
                name.className = 'selected-attachment-name';
                name.textContent = file.name;

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'remove-selected-attachment';
                removeButton.textContent = '×';
                removeButton.setAttribute('aria-label', 'Remove ' + file.name);

                removeButton.addEventListener('click', function () {
                    selectedFiles.splice(index, 1);

                    updateFileInput();
                    renderSelectedFiles();
                });

                item.appendChild(name);
                item.appendChild(removeButton);

                fileNamesContainer.appendChild(item);
            });
        }

        fileInput.addEventListener('change', function () {
            selectedFiles = Array.from(fileInput.files);
            renderSelectedFiles();
        });

        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    });
</script>
@endpush
