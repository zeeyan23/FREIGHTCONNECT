<?php

namespace App\Http\Controllers;

use App\Models\MarketplaceConversation;
use App\Models\MarketplaceConversationRequirement;
use App\Models\MarketplaceUser;
use App\Models\TradeBuyer;
use App\Models\TradeSupplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\MarketplaceMessage;
use App\Models\MarketplaceMessageAttachment;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MarketplaceConversationController extends Controller
{
    /**
     * Start a conversation or reopen an existing shared conversation.
     */

    
    public function store(Request $request, string $type, int $requirementId)
    {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        $modelClass = match ($type) {
            'buyer' => TradeBuyer::class,
            'seller' => TradeSupplier::class,
            default => abort(404),
        };

        $conversation = DB::transaction(function () use (
            $modelClass,
            $requirementId,
            $type,
            $user
        ) {
            $requirement = $modelClass::query()
                ->lockForUpdate()
                ->findOrFail($requirementId);

            $ownerId = (int) $requirement->marketplace_user_id;

            abort_unless(
                $ownerId,
                422,
                'This requirement is not available for enquiries.'
            );

            abort_unless(
                $ownerId !== (int) $user->id,
                403,
                'You cannot start a conversation with yourself.'
            );

            $userOneId = min($ownerId, (int) $user->id);
            $userTwoId = max($ownerId, (int) $user->id);

            // First, look for an existing conversation.
            $conversation = MarketplaceConversation::query()
                ->where('requirement_type', $type)
                ->where('requirement_id', $requirement->id)
                ->where('initiator_id', $user->id)
                ->first();

            // Verify existing conversation ownership and participants.
            if ($conversation) {
                abort_unless(
                    (int) $conversation->owner_id === $ownerId &&
                    (int) $conversation->user_one_id === $userOneId &&
                    (int) $conversation->user_two_id === $userTwoId,
                    403,
                    'You are not authorized to access this conversation.'
                );
            }

            // Only create a new conversation if the requirement is open.
            if (!$conversation) {

                abort_unless(
                    $requirement->isAcceptingEnquiries(),
                    403,
                    'This requirement is closed and no longer accepts enquiries.'
                );

                $conversation = MarketplaceConversation::firstOrCreate(
                    [
                        'requirement_type' => $type,
                        'requirement_id' => $requirement->id,
                        'initiator_id' => $user->id,
                    ],
                    [
                        'owner_id' => $ownerId,
                        'user_one_id' => $userOneId,
                        'user_two_id' => $userTwoId,
                        'deal_status' => MarketplaceConversation::STATUS_PENDING,
                    ]
                );
            }

            // Ensure the requirement association exists.
            MarketplaceConversationRequirement::firstOrCreate(
                [
                    'conversation_id' => $conversation->id,
                    'requirement_type' => $type,
                    'requirement_id' => $requirement->id,
                ],
                [
                    'requirement_owner_id' => $ownerId,
                    'deal_status' => MarketplaceConversationRequirement::STATUS_PENDING,
                ]
            );

            return $conversation;
        });

        return redirect()->route('marketplace.chat.show', $conversation);
    }



    /**
     * Display a shared conversation.
     */
    public function show(MarketplaceConversation $conversation)
    {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Only the two canonical participants can access this conversation.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        // Load all requirements linked to this conversation.
        $conversationRequirements = $conversation->requirements()
            ->latest('id')
            ->get();

        abort_if($conversationRequirements->isEmpty(), 404);

        // Keep the existing single-requirement view compatible.
        // The most recently linked requirement is displayed in the panel.
        $activeConversationRequirement = $conversationRequirements->first();

        $modelClass = match ($activeConversationRequirement->requirement_type) {
            'buyer' => TradeBuyer::class,
            'seller' => TradeSupplier::class,
            default => abort(404),
        };

        $requirement = $modelClass::findOrFail(
            $activeConversationRequirement->requirement_id
        );

        // Verify the requirement still belongs to its recorded owner.
        abort_unless(
            (int) $requirement->marketplace_user_id ===
            (int) $activeConversationRequirement->requirement_owner_id,
            404
        );

        // Determine whether the current user can see company details.
        $canViewCompanyDetails = !$requirement->is_trade_member
            || $user->isTradeMember();

        // Get the marketplace sidebar logo.
        $sidebarLogo = app(TradeRequirementController::class)
            ->getMarketplaceSidebarLogo();

        // Load participants, messages and attachments.
        $conversation->load([
            'userOne',
            'userTwo',
            'messages.sender',
            'messages.attachments',
        ]);

        // Identify the other participant using canonical IDs.
        $otherParticipant = (int) $user->id === (int) $conversation->user_one_id
            ? $conversation->userTwo
            : $conversation->userOne;

        // Find the other participant's latest company requirement.
        $buyerProfile = $otherParticipant->buyerRequirements()
            ->whereNotNull('company_name')
            ->latest()
            ->first();

        $sellerProfile = $otherParticipant->sellerRequirements()
            ->whereNotNull('company_name')
            ->latest()
            ->first();

        // Select whichever profile was created most recently.
        if ($buyerProfile && $sellerProfile) {
            $otherCompanyProfile = $buyerProfile->created_at >= $sellerProfile->created_at
                ? $buyerProfile
                : $sellerProfile;
        } else {
            $otherCompanyProfile = $buyerProfile ?? $sellerProfile;
        }

        // Respect Trade Member company visibility.
        $otherCompanyName = null;

        if (
            $otherCompanyProfile &&
            (
                !$otherCompanyProfile->is_trade_member ||
                $user->isTradeMember()
            )
        ) {
            $otherCompanyName = $otherCompanyProfile->company_name;
        }

        return view('marketplace.chat.show', compact(
            'conversation',
            'requirement',
            'conversationRequirements',
            'activeConversationRequirement',
            'canViewCompanyDetails',
            'sidebarLogo',
            'otherCompanyName'
        ));
    }

    public function sendMessage(Request $request, MarketplaceConversation $conversation)
    {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Only conversation participants can send messages.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:5000', 'required_without:attachments'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => [
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx',
            ],
        ]);

        // Do not allow messages in a conversation with no active deal.
        abort_unless(
            $conversation->requirements()
                ->whereIn('deal_status', [
                    MarketplaceConversationRequirement::STATUS_PENDING,
                    MarketplaceConversationRequirement::STATUS_ACCEPTED,
                    MarketplaceConversationRequirement::STATUS_AWAITING_CONFIRMATION,
                    MarketplaceConversationRequirement::STATUS_CANCELLATION_PENDING,
                ])
                ->exists(),
            403,
            'This conversation is locked.'
        );

        // Message persistence will be added in the next step.
        $storedFiles = [];

        try {
            // Store uploaded files on Laravel's private local disk.
            foreach ($request->file('attachments', []) as $file) {
                $path = $file->store('marketplace-chat', 'local');

                $storedFiles[] = [
                    'file_path' => $path,
                    'original_name' => basename($file->getClientOriginalName()),
                    'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                    'file_size' => $file->getSize(),
                ];
            }

            DB::transaction(function () use ($conversation, $user, $validated, $storedFiles) {
                $message = $conversation->messages()->create([
                    'sender_id' => $user->id,
                    'message' => $validated['message'] ?? null,
                ]);

                foreach ($storedFiles as $fileData) {
                    $message->attachments()->create($fileData);
                }

                $conversation->update([
                    'last_message_at' => now(),
                ]);
            });
        } catch (Throwable $exception) {
            // Remove uploaded files if the database operation fails.
            foreach ($storedFiles as $fileData) {
                Storage::disk('local')->delete($fileData['file_path']);
            }

            throw $exception;
        }

        return redirect()->route('marketplace.chat.show', $conversation)
            ->with('success', 'Message sent successfully.');
    }


    public function downloadAttachment(
        MarketplaceConversation $conversation,
        MarketplaceMessageAttachment $attachment
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Only conversation participants can download attachments.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        // Ensure this attachment belongs to a message
        // inside the requested conversation.
        $attachment = MarketplaceMessageAttachment::query()
            ->whereKey($attachment->id)
            ->whereHas('message', function ($query) use ($conversation) {
                $query->where('conversation_id', $conversation->id);
            })
            ->firstOrFail();

        // Verify that the private file actually exists.
        abort_unless(
            Storage::disk('local')->exists($attachment->file_path),
            404,
            'Attachment not found.'
        );

        // Force a download instead of exposing the storage path.
        return Storage::disk('local')->download(
            $attachment->file_path,
            basename($attachment->original_name),
            [
                'Content-Type' => $attachment->mime_type
                    ?: 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }


    public function accept(
        MarketplaceConversation $conversation,
        MarketplaceConversationRequirement $conversationRequirement
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Verify that the current user belongs to this conversation.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        DB::transaction(function () use (
            $conversation,
            $conversationRequirement,
            $user
        ) {
            // Lock the exact requirement associated with this conversation.
            $requirement = MarketplaceConversationRequirement::query()
                ->whereKey($conversationRequirement->id)
                ->where('conversation_id', $conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only the requirement owner can accept.
            abort_unless(
                (int) $requirement->requirement_owner_id === (int) $user->id,
                403,
                'Only the requirement owner can accept this proposal.'
            );

            // Only pending proposals can be accepted.
            abort_unless(
                $requirement->deal_status ===
                    MarketplaceConversationRequirement::STATUS_PENDING,
                409,
                'This proposal is no longer pending.'
            );

            $requirement->update([
                'deal_status' => MarketplaceConversationRequirement::STATUS_AWAITING_CONFIRMATION,
            ]);
        });

        return redirect()
            ->route('marketplace.chat.show', $conversation)
            ->with(
                'success',
                'Proposal accepted. Awaiting confirmation from the other participant.'
            );
    }


    public function reject(
        MarketplaceConversation $conversation,
        MarketplaceConversationRequirement $conversationRequirement
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Verify that the current user belongs to this conversation.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        DB::transaction(function () use (
            $conversation,
            $conversationRequirement,
            $user
        ) {
            // Lock the exact requirement associated with this conversation.
            $requirement = MarketplaceConversationRequirement::query()
                ->whereKey($conversationRequirement->id)
                ->where('conversation_id', $conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only the requirement owner can reject.
            abort_unless(
                (int) $requirement->requirement_owner_id === (int) $user->id,
                403,
                'Only the requirement owner can reject this proposal.'
            );

            // Only pending proposals can be rejected.
            abort_unless(
                $requirement->deal_status ===
                    MarketplaceConversationRequirement::STATUS_PENDING,
                409,
                'This proposal is no longer pending.'
            );

            $requirement->update([
                'deal_status' =>
                    MarketplaceConversationRequirement::STATUS_REJECTED,
            ]);
        });

        return redirect()
            ->route('marketplace.chat.show', $conversation)
            ->with('success', 'Proposal rejected successfully.');
    }



    public function cancel(
        MarketplaceConversation $conversation,
        MarketplaceConversationRequirement $conversationRequirement
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        DB::transaction(function () use (
            $conversation,
            $conversationRequirement,
            $user
        ) {
            $association = MarketplaceConversationRequirement::query()
                ->whereKey($conversationRequirement->id)
                ->where('conversation_id', $conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $association->requirement_owner_id === (int) $user->id,
                403,
                'Only the requirement owner can request cancellation.'
            );

            abort_unless(
                $association->deal_status ===
                    MarketplaceConversationRequirement::STATUS_ACCEPTED,
                409,
                'Only an accepted deal can be cancelled.'
            );

            $association->update([
                'deal_status' =>
                    MarketplaceConversationRequirement::STATUS_CANCELLATION_PENDING,
            ]);
        });

        return redirect()
            ->route('marketplace.chat.show', $conversation)
            ->with('success', 'Cancellation request sent. Waiting for the other participant to confirm.');
    }


    public function confirmCancellation(
        MarketplaceConversation $conversation,
        MarketplaceConversationRequirement $conversationRequirement
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        DB::transaction(function () use (
            $conversation,
            $conversationRequirement,
            $user
        ) {
            $association = MarketplaceConversationRequirement::query()
                ->whereKey($conversationRequirement->id)
                ->where('conversation_id', $conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $association->requirement_owner_id !== (int) $user->id,
                403,
                'The requirement owner cannot confirm their own cancellation request.'
            );

            abort_unless(
                $association->deal_status ===
                    MarketplaceConversationRequirement::STATUS_CANCELLATION_PENDING,
                409,
                'There is no pending cancellation request.'
            );

            $modelClass = match ($association->requirement_type) {
                'buyer' => TradeBuyer::class,
                'seller' => TradeSupplier::class,
                default => abort(404),
            };

            $requirement = $modelClass::query()
                ->lockForUpdate()
                ->findOrFail($association->requirement_id);

            // Reopen the original requirement.
            $requirement->status = $modelClass::STATUS_OPEN;
            $requirement->save();

            // Finalize cancellation for this association only.
            $association->update([
                'deal_status' =>
                    MarketplaceConversationRequirement::STATUS_CANCELLED,
            ]);
        });

        return redirect()
            ->route('marketplace.chat.show', $conversation)
            ->with('success', 'Cancellation confirmed. The requirement is available for new enquiries.');
    }


    public function declineCancellation(
        MarketplaceConversation $conversation,
        MarketplaceConversationRequirement $conversationRequirement
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        DB::transaction(function () use (
            $conversation,
            $conversationRequirement,
            $user
        ) {
            $association = MarketplaceConversationRequirement::query()
                ->whereKey($conversationRequirement->id)
                ->where('conversation_id', $conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $association->requirement_owner_id !== (int) $user->id,
                403,
                'The requirement owner cannot decline their own cancellation request.'
            );

            abort_unless(
                $association->deal_status ===
                    MarketplaceConversationRequirement::STATUS_CANCELLATION_PENDING,
                409,
                'There is no pending cancellation request.'
            );

            // Declining cancellation restores the accepted deal.
            $association->update([
                'deal_status' =>
                    MarketplaceConversationRequirement::STATUS_ACCEPTED,
            ]);
        });

        return redirect()
            ->route('marketplace.chat.show', $conversation)
            ->with('success', 'Cancellation request declined. The deal remains accepted.');
    }



    public function confirm(
    MarketplaceConversation $conversation,
    MarketplaceConversationRequirement $conversationRequirement
    ) {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Verify that the user belongs to this conversation.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->user_one_id,
                (int) $conversation->user_two_id,
            ], true),
            403
        );

        DB::transaction(function () use (
            $conversation,
            $conversationRequirement,
            $user
        ) {
            $requirement = MarketplaceConversationRequirement::query()
                ->whereKey($conversationRequirement->id)
                ->where('conversation_id', $conversation->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only the participant who does not own the requirement can confirm.
            abort_unless(
                (int) $requirement->requirement_owner_id !== (int) $user->id,
                403,
                'The requirement owner cannot confirm their own proposal.'
            );

            // Only proposals awaiting confirmation can be confirmed.
            abort_unless(
                $requirement->deal_status ===
                    MarketplaceConversationRequirement::STATUS_AWAITING_CONFIRMATION,
                409,
                'This proposal is not awaiting confirmation.'
            );

            $requirement->update([
                'deal_status' =>
                    MarketplaceConversationRequirement::STATUS_ACCEPTED,
            ]);
        });

        return redirect()
            ->route('marketplace.chat.show', $conversation)
            ->with('success', 'Deal confirmed successfully.');
    }


    
    public function index(Request $request)
    {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Allowed filter values
        $allowedStatuses = [
            MarketplaceConversationRequirement::STATUS_PENDING,
            MarketplaceConversationRequirement::STATUS_AWAITING_CONFIRMATION,
            MarketplaceConversationRequirement::STATUS_ACCEPTED,
            MarketplaceConversationRequirement::STATUS_REJECTED,
            MarketplaceConversationRequirement::STATUS_CANCELLED,
        ];

        $statusFilter = in_array(
            $request->query('status'),
            $allowedStatuses,
            true
        ) ? $request->query('status') : null;

        $typeFilter = in_array(
            $request->query('type'),
            ['buyer', 'seller'],
            true
        ) ? $request->query('type') : null;

        $conversationsQuery = MarketplaceConversation::query()
            ->where(function ($query) use ($user) {
                $query->where('user_one_id', $user->id)
                    ->orWhere('user_two_id', $user->id);
            })
            ->with([
                'userOne',
                'userTwo',
                'latestMessage.sender',
                'requirements',
            ]);

        // Both filters must match the same linked requirement.
        if ($statusFilter || $typeFilter) {
            $conversationsQuery->whereHas('requirements', function ($query) use (
                $statusFilter,
                $typeFilter
            ) {
                if ($statusFilter) {
                    $query->where('deal_status', $statusFilter);
                }

                if ($typeFilter) {
                    $query->where('requirement_type', $typeFilter);
                }
            });
        }

        $conversations = $conversationsQuery
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        $sidebarLogo = app(TradeRequirementController::class)
            ->getMarketplaceSidebarLogo();

        return view('marketplace.chat.index', compact(
            'conversations',
            'sidebarLogo',
            'statusFilter',
            'typeFilter'
        ));
    }

}
