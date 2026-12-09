<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\TradeSupplier;
use App\Models\TradeBuyer;
use App\Models\TraderMemberAccount;
use App\Http\Requests\StoreTradeSupplierRequest;
use App\Http\Requests\StoreTradeBuyerRequest;
use Illuminate\Support\Facades\Storage;
use App\Models\MarketplaceUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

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
    ) {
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
        $member = null;

        // Check authenticated Trade Member
        $credential = Auth::guard('trade_member')->user();

        if ($credential) {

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
            if (strtolower(trim($member->business_email)) !== $email) {
                return response()->json([
                    'message' => 'Please use your registered Trade Member business email.',
                ], 422);
            }

            $isTradeMember = true;
            $tradeMemberAccountId = $member->id;

        } else {

            /*
            |--------------------------------------------------------------------------
            | Prevent Trade Member Email from Being Used as Guest
            |--------------------------------------------------------------------------
            */

            $existingTradeMember = TraderMemberAccount::query()
                ->whereRaw('LOWER(business_email) = ?', [$email])
                ->exists();

            if ($existingTradeMember) {
                return response()->json([
                    'message' => 'This email is already registered as a Trade Member. Please log in using your Trade Member account.',
                ], 422);
            }

            // Guest email must match the verified session email
            $verifiedEmail = $request->session()->get('guest_verified_email');

            if (!$verifiedEmail || strtolower(trim($verifiedEmail)) !== $email) {
                return response()->json([
                    'message' => 'Please verify your business email before submitting the form.',
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Prepare Requirement Data
        |--------------------------------------------------------------------------
        */

        $data = $validated;

        $data['business_email'] = $email;
        $data['is_trade_member'] = $isTradeMember;
        $data['trader_member_account_id'] = $tradeMemberAccountId;
        $data['email_verified'] = true;

        // Handle company logo
        if ($isTradeMember) {

            $data['company_logo'] = $member->company_logo;

        } elseif ($request->hasFile('company_logo')) {

            $data['company_logo'] = $request
                ->file('company_logo')
                ->store('trade-requirement-logos', 'local');
        }

        /*
        |--------------------------------------------------------------------------
        | Create / Reuse Marketplace Account and Save Requirement
        |--------------------------------------------------------------------------
        */

        try {

            [$marketplaceUser, $requirement] = DB::transaction(function () use (
                $email,
                $validated,
                $data,
                $isTradeMember,
                $tradeMemberAccountId,
                $modelClass
            ) {

                // Find existing marketplace account by verified email
                $marketplaceUser = MarketplaceUser::query()
                    ->where('email', $email)
                    ->lockForUpdate()
                    ->first();

                if (!$marketplaceUser) {

                    // Create a new marketplace account
                    $marketplaceUser = MarketplaceUser::create([
                        'name' => $validated['contact_person_name'] ?? null,
                        'email' => $email,
                        'email_verified_at' => now(),
                        'trader_member_account_id' => $tradeMemberAccountId,
                    ]);

                } else {

                    // Prevent linking an account to a different Trade Member
                    if (
                        $isTradeMember &&
                        $marketplaceUser->trader_member_account_id !== null &&
                        (int) $marketplaceUser->trader_member_account_id !== (int) $tradeMemberAccountId
                    ) {
                        throw ValidationException::withMessages([
                            'business_email' => 'This email is already associated with another Trade Member account.',
                        ]);
                    }

                    // Update missing account information
                    $updates = [];

                    if (!$marketplaceUser->name) {
                        $updates['name'] = $validated['contact_person_name'] ?? null;
                    }

                    if (!$marketplaceUser->email_verified_at) {
                        $updates['email_verified_at'] = now();
                    }

                    if (
                        $isTradeMember &&
                        !$marketplaceUser->trader_member_account_id
                    ) {
                        $updates['trader_member_account_id'] = $tradeMemberAccountId;
                    }

                    if (!empty($updates)) {
                        $marketplaceUser->update($updates);
                        $marketplaceUser->refresh();
                    }
                }

                // Link requirement to marketplace account
                $data['marketplace_user_id'] = $marketplaceUser->id;

                // Save buyer or supplier requirement
                $requirement = $modelClass::create($data);

                return [$marketplaceUser, $requirement];
            });

        } catch (\Throwable $e) {

            // Remove uploaded logo if database operation fails
            if (
                !empty($data['company_logo']) &&
                !$isTradeMember
            ) {
                Storage::disk('local')->delete($data['company_logo']);
            }

            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | Automatically Log In Marketplace User
        |--------------------------------------------------------------------------
        */

        $marketplaceUser->forceFill([
            'last_login_at' => now(),
        ])->save();

        Auth::guard('marketplace')->login($marketplaceUser);

        // Regenerate session after login
        $request->session()->regenerate();

        // Clear guest verification after successful submission
        $request->session()->forget('guest_verified_email');

        return redirect()
            ->route('marketplace.my-requirements')
            ->with('success', 'Your requirement has been submitted successfully.');
    }


    public function myRequirements()
    {
        $marketplaceUser = Auth::guard('marketplace')->user();

        $buyerRequirements = $marketplaceUser
            ->buyerRequirements()
            ->latest()
            ->paginate(6, ['*'], 'buyers_page');

        $sellerRequirements = $marketplaceUser
            ->sellerRequirements()
            ->latest()
            ->paginate(6, ['*'], 'sellers_page');

        $sidebarLogo = $marketplaceUser
            ->buyerRequirements()
            ->whereNotNull('company_logo')
            ->latest()
            ->value('company_logo')
            ?? $marketplaceUser
                ->sellerRequirements()
                ->whereNotNull('company_logo')
                ->latest()
                ->value('company_logo');

        return view('marketplace.my-requirements', compact(
            'marketplaceUser',
            'buyerRequirements',
            'sellerRequirements',
            'sidebarLogo'
        ));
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

    public function checkTradeMemberEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $exists = TraderMemberAccount::query()
            ->whereRaw('LOWER(business_email) = ?', [$email])
            ->exists();

        return response()->json([
            'registered' => $exists,
        ]);
    }
}
