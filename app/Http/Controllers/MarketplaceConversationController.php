<?php

namespace App\Http\Controllers;

use App\Models\MarketplaceConversation;
use App\Models\MarketplaceUser;
use App\Models\TradeBuyer;
use App\Models\TradeSupplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarketplaceConversationController extends Controller
{
    /**
     * Start a conversation or reopen an existing one.
     */
    public function store(Request $request, string $type, int $requirementId)
    {
        // Only authenticated marketplace users can start conversations.
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Resolve the requirement model using an explicit whitelist.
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
            // Lock the requirement while creating or finding its conversation.
            $requirement = $modelClass::query()
                ->lockForUpdate()
                ->findOrFail($requirementId);

            $ownerId = $requirement->marketplace_user_id;

            // Requirements without an associated marketplace account
            // cannot receive conversations.
            abort_unless($ownerId, 422, 'This requirement is not available for enquiries.');

            // A user cannot contact themselves.
            abort_unless(
                (int) $ownerId !== (int) $user->id,
                403,
                'You cannot start a conversation with yourself.'
            );

            // Reopen the existing conversation or create a new one.
            return MarketplaceConversation::firstOrCreate(
                [
                    'requirement_type' => $type,
                    'requirement_id' => $requirement->id,
                    'initiator_id' => $user->id,
                ],
                [
                    'owner_id' => $ownerId,
                    'deal_status' => MarketplaceConversation::STATUS_PENDING,
                ]
            );
        });

        return redirect()->route('marketplace.chat.show', $conversation);
    }

    /**
     * Display a conversation.
     */
    
    public function show(MarketplaceConversation $conversation)
    {
        $user = Auth::guard('marketplace')->user();

        abort_unless($user instanceof MarketplaceUser, 401);

        // Only the conversation owner or initiator can access it.
        abort_unless(
            in_array((int) $user->id, [
                (int) $conversation->owner_id,
                (int) $conversation->initiator_id,
            ], true),
            403
        );

        // Load the associated requirement.
        $requirement = match ($conversation->requirement_type) {
            'buyer' => TradeBuyer::findOrFail($conversation->requirement_id),
            'seller' => TradeSupplier::findOrFail($conversation->requirement_id),
            default => abort(404),
        };

        // Verify that the requirement still belongs to the recorded owner.
        abort_unless(
            (int) $requirement->marketplace_user_id === (int) $conversation->owner_id,
            404
        );

        // Determine whether the current user can see company details.
        $canViewCompanyDetails = !$requirement->is_trade_member
            || $user->isTradeMember();

        // Get the marketplace sidebar logo.
        $sidebarLogo = app(TradeRequirementController::class)
            ->getMarketplaceSidebarLogo();

        // Load conversation participants, messages and attachments.
        $conversation->load([
            'owner',
            'initiator',
            'messages.sender',
            'messages.attachments',
        ]);

        // Identify the other participant in this conversation.
        $otherParticipant = (int) $user->id === (int) $conversation->owner_id
            ? $conversation->initiator
            : $conversation->owner;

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
            'canViewCompanyDetails',
            'sidebarLogo',
            'otherCompanyName'
        ));
    }

}