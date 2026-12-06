<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\TradeSupplier;
use App\Models\TradeBuyer;
use App\Models\TraderMemberAccount;
use App\Http\Requests\StoreTradeSupplierRequest;
use App\Http\Requests\StoreTradeBuyerRequest;
use Illuminate\Support\Facades\Storage;

class TradeRequirementController extends Controller
{
    /**
     * Store Seller / Supplier Requirement
     */
    public function storeSupplier(StoreTradeSupplierRequest $request)
    {
        return $this->saveRequirement(
            $request,
            TradeSupplier::class
        );
    }

    public function storeBuyer(StoreTradeBuyerRequest $request)
    {
        return $this->saveRequirement(
            $request,
            TradeBuyer::class
        );
    }

    /**
     * Common method for saving Buyer and Supplier requirements
     */
    private function saveRequirement(
        FormRequest $request,
        string $modelClass
    ): JsonResponse {

        // Validate submitted form data
        $validated = $request->validated();

        $email = strtolower(trim($validated['business_email']));

        /*
        |--------------------------------------------------------------------------
        | Identify Trade Member or Guest
        |--------------------------------------------------------------------------
        */

        $isTradeMember = false;
        $tradeMemberAccountId = null;

        // Check authenticated Trade Member
        $credential = Auth::guard('trade_member')->user();

        if ($credential) {

            // Get associated Trade Member account
            $member = TraderMemberAccount::query()
                ->where('id', $credential->trader_member_account_id)
                ->whereRaw('LOWER(application_status) = ?', ['approved'])
                ->first();

            if (!$member) {
                return response()->json([
                    'message' => 'Unable to verify your Trade Member account. Please log in again.',
                ], 401);
            }

            // Ensure submitted email matches registered business email
            if (strtolower($member->business_email) !== $email) {
                return response()->json([
                    'message' => 'Please use your registered Trade Member business email.',
                ], 422);
            }

            $isTradeMember = true;
            $tradeMemberAccountId = $member->id;

        } else {

            /*
             * Guest email verification
             * Email must match the verified session email.
             */

            $verifiedEmail = $request->session()->get('guest_verified_email');

            if (!$verifiedEmail || strtolower($verifiedEmail) !== $email) {
                return response()->json([
                    'message' => 'Please verify your business email before submitting the form.',
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Prepare Database Data
        |--------------------------------------------------------------------------
        */

        $data = $validated;

        $data['business_email'] = $email;

        // These values are controlled by the server, not the submitted form.
        $data['is_trade_member'] = $isTradeMember;

        $data['trader_member_account_id'] = $tradeMemberAccountId;

        // Email is verified only after server-side verification.
        $data['email_verified'] = true;

        if ($isTradeMember) {

            // Reuse the existing Trade Member company logo.
            $data['company_logo'] = $member->company_logo;

        } else {

            // Store the logo uploaded by a non-Trade Member.
            if ($request->hasFile('company_logo')) {
                $data['company_logo'] = $request
                    ->file('company_logo')
                    ->store('trade-requirement-logos', 'local');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Save Buyer / Supplier Requirement
        |--------------------------------------------------------------------------
        */

        $requirement = $modelClass::create($data);

        return response()->json([
            'success' => true,
            'message' => $isTradeMember
                ? 'Your requirement has been submitted successfully as a Trade Member.'
                : 'Your requirement has been submitted successfully.',
            'data' => [
                'id' => $requirement->id,
                'business_email' => $requirement->business_email,
                'is_trade_member' => $requirement->is_trade_member,
                'application_status' => 'pending',
            ],
        ], 201);
    }

    /**
     * Display all Supplier Requirements
     */
    public function suppliers()
    {
        $requirements = TradeSupplier::query()
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $credential = Auth::guard('trade_member')->user();

        $currentMemberId = $credential?->trader_member_account_id;

        $countries = include base_path(
            'vendor/umpirsky/country-list/data/en/country.php'
        );

        return view('search.suppliers', compact(
            'requirements',
            'currentMemberId',
            'countries'
        ));
    }

    /**
     * Display all Buyer Requirements
     */
    public function buyers()
    {
        $requirements = TradeBuyer::query()
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $credential = Auth::guard('trade_member')->user();

        $currentMemberId = $credential?->trader_member_account_id;

        $countries = include base_path(
            'vendor/umpirsky/country-list/data/en/country.php'
        );

        return view('search.buyers', compact(
            'requirements',
            'currentMemberId',
            'countries'
        ));
    }

    /**
     * Display Buyer Marketplace
     */
    public function buyerMarketplace()
    {
        $requirements = TradeBuyer::query()
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $sidebarLogo = TradeBuyer::whereNotNull('company_logo')
            ->latest()
            ->value('company_logo');

        
        $credential = Auth::guard('trade_member')->user();

        $currentMemberId = $credential?->trader_member_account_id;

        return view('marketplace.buyers', compact(
            'requirements',
            'currentMemberId',
            'sidebarLogo'
        ));
    }

    /**
     * Display Seller Marketplace
     */
    public function sellerMarketplace()
    {
        $requirements = TradeSupplier::query()
            ->latest()
            ->paginate(12)
            ->withQueryString();
        
        $sidebarLogo = TradeBuyer::whereNotNull('company_logo')
            ->latest()
            ->value('company_logo');

        $credential = Auth::guard('trade_member')->user();

        $currentMemberId = $credential?->trader_member_account_id;

        return view('marketplace.seller', compact(
            'requirements',
            'currentMemberId',
            'sidebarLogo'
        ));
    }
}
