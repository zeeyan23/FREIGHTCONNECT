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
    

    
    public function getMarketplaceSidebarLogo(): ?string
        {
            $marketplaceUser = Auth::guard('marketplace')->user();

            if (!$marketplaceUser) {
                return null;
            }

            return $marketplaceUser->buyerRequirements()
                ->whereNotNull('company_logo')
                ->latest()
                ->value('company_logo')
                ?? $marketplaceUser->sellerRequirements()
                    ->whereNotNull('company_logo')
                    ->latest()
                    ->value('company_logo')
                ?? $marketplaceUser->tradeMemberAccount?->company_logo;
        }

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
                // return response()->json([
                //     'message' => 'Unable to verify your Trade Member account. Please log in again.',
                // ], 401);
                return back()
                    ->withErrors([
                        'business_email' => 'Unable to verify your Trade Member account. Please log in again.',
                    ])
                    ->withInput();
            }

            // Ensure submitted email matches registered business email
            if (strtolower(trim($member->business_email)) !== $email) {
                // return response()->json([
                //     'message' => 'Please use your registered Trade Member business email.',
                // ], 422);

                return back()
                    ->withErrors([
                        'business_email' => 'Please use your registered Trade Member business email.',
                    ])
                    ->withInput();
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
                // return response()->json([
                //     'message' => 'This email is already registered as a Trade Member. Please log in using your Trade Member account.',
                // ], 422);

                return back()
                    ->withErrors([
                        'business_email' => 'This email is already registered as a Trade Member. Please log in using your Trade Member account.',
                    ])
                    ->withInput();
            }

            // Guest email must match the verified session email
            $verifiedEmail = $request->session()->get('guest_verified_email');

            if (!$verifiedEmail || strtolower(trim($verifiedEmail)) !== $email) {
                // return response()->json([
                //     'message' => 'Please verify your business email before submitting the form.',
                // ], 422);

                return back()
                    ->withErrors([
                        'business_email' => 'Please verify your business email before submitting the form.',
                    ])
                    ->withInput();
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
        
        // Track only newly uploaded non-member logos for cleanup
        $uploadedLogoPath = null;

        // Handle company logo
        if ($isTradeMember) {

            // Keep the existing Trade Member logo path
            $data['company_logo'] = $member->company_logo;

        } elseif ($request->hasFile('company_logo')) {

            // Determine the correct folder based on requirement type
            if ($modelClass === TradeBuyer::class) {
                $logoDirectory = 'trader-requirements/buyer-company-logos';
            } elseif ($modelClass === TradeSupplier::class) {
                $logoDirectory = 'trader-requirements/seller-company-logos';
            } else {
                throw new \InvalidArgumentException(
                    'Unsupported requirement model.'
                );
            }

            // Store the uploaded non-member company logo
            $uploadedLogoPath = $request
                ->file('company_logo')
                ->store($logoDirectory, 'local');

            $data['company_logo'] = $uploadedLogoPath;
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

            if ($uploadedLogoPath) {
                Storage::disk('local')->delete($uploadedLogoPath);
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
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', today());
            })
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
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', today());
            })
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

    public function marketplaceHome()
    {
        $sidebarLogo = $this->getMarketplaceSidebarLogo();

        return view('marketplace.index', compact('sidebarLogo'));
    }

    /**
     * Display Buyer Marketplace
     */
    public function buyerMarketplace()
    {
        $marketplaceUser = Auth::guard('marketplace')->user();
        $credential = Auth::guard('trade_member')->user();

        // Only approved Trade Members can view other buyers' requirements.
        abort_unless(
            $marketplaceUser?->isTradeMember(),
            403,
            'Become an approved Trade Member to view other buyers\' requirements.'
        );

        $currentMemberId = $credential?->trader_member_account_id
            ?? $marketplaceUser?->trader_member_account_id;

        $query = TradeBuyer::query()
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', today());
            });

        // Exclude requirements created by the logged-in Marketplace User
        if ($marketplaceUser) {
            $query->where(function ($q) use ($marketplaceUser) {
                $q->whereNull('marketplace_user_id')
                    ->orWhere('marketplace_user_id', '!=', $marketplaceUser->id);
            });
        }

        // Exclude requirements created by the logged-in Trade Member
        if ($currentMemberId) {
            $query->where(function ($q) use ($currentMemberId) {
                $q->whereNull('trader_member_account_id')
                    ->orWhere('trader_member_account_id', '!=', $currentMemberId);
            });
        }

        $requirements = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $sidebarLogo = $this->getMarketplaceSidebarLogo();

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
        $marketplaceUser = Auth::guard('marketplace')->user();
        $credential = Auth::guard('trade_member')->user();

        // Only approved Trade Members can view other sellers' requirements.
        abort_unless(
            $marketplaceUser?->isTradeMember(),
            403,
            'Become an approved Trade Member to view other sellers\' requirements.'
        );
        $currentMemberId = $credential?->trader_member_account_id
            ?? $marketplaceUser?->trader_member_account_id;

        $query = TradeSupplier::query()
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', today());
            });

        // Exclude requirements created by the logged-in Marketplace User
        if ($marketplaceUser) {
            $query->where(function ($q) use ($marketplaceUser) {
                $q->whereNull('marketplace_user_id')
                    ->orWhere('marketplace_user_id', '!=', $marketplaceUser->id);
            });
        }

        // Exclude requirements created by the logged-in Trade Member
        if ($currentMemberId) {
            $query->where(function ($q) use ($currentMemberId) {
                $q->whereNull('trader_member_account_id')
                    ->orWhere('trader_member_account_id', '!=', $currentMemberId);
            });
        }

        $requirements = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $sidebarLogo = $this->getMarketplaceSidebarLogo();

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
