<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TraderMemberAccount;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\MarketplaceUser;

class MarketplaceAuthController extends Controller
{
    /**
     * Display the Marketplace login page.
     */
    public function create()
    {
        if (Auth::guard('marketplace')->check()) {
            return redirect()->route('marketplace.buyers');
        }
        $countries = include base_path(
            'vendor/umpirsky/country-list/data/en/country.php'
        );
            return view('marketplace.auth.login', compact('countries'));

    }

    /**
     * Authenticate a Marketplace user.
     */


    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $password = $validated['password'];

        /*
        |--------------------------------------------------------------------------
        | Check Whether This Is a Trade Member
        |--------------------------------------------------------------------------
        */

        $member = TraderMemberAccount::query()
            ->whereRaw('LOWER(business_email) = ?', [$email])
            ->first();

        if ($member) {

            // Only approved Trade Members can access the Marketplace.
            if (strtolower($member->application_status) !== 'approved') {
                return back()
                    ->withErrors([
                        'email' => 'Your Trade Member account is not approved.',
                    ])
                    ->onlyInput('email');
            }

            // Retrieve the existing Trade Member credentials.
            $credential = $member->credentials;

            if (!$credential || !Hash::check($password, $credential->password)) {
                return back()
                    ->withErrors([
                        'email' => 'The email or password you entered is incorrect.',
                    ])
                    ->onlyInput('email');
            }

            /*
            |--------------------------------------------------------------------------
            | Find or Create Linked Marketplace Account
            |--------------------------------------------------------------------------
            */

            try {

                $user = DB::transaction(function () use ($email, $member, $credential) {

                    $marketplaceUser = MarketplaceUser::query()
                        ->where('email', $email)
                        ->lockForUpdate()
                        ->first();

                    if (!$marketplaceUser) {

                        $marketplaceUser = MarketplaceUser::create([
                            'email' => $email,
                            'email_verified_at' => $credential->email_verified_at ?? now(),
                            'trader_member_account_id' => $member->id,
                        ]);

                    } else {

                        // Never associate an account with a different Trade Member.
                        if (
                            $marketplaceUser->trader_member_account_id !== null &&
                            (int) $marketplaceUser->trader_member_account_id !== (int) $member->id
                        ) {
                            return null;
                        }

                        $updates = [];

                        if (!$marketplaceUser->trader_member_account_id) {
                            $updates['trader_member_account_id'] = $member->id;
                        }

                        if (!$marketplaceUser->email_verified_at) {
                            $updates['email_verified_at'] =
                                $credential->email_verified_at ?? now();
                        }

                        if (!empty($updates)) {
                            $marketplaceUser->update($updates);
                            $marketplaceUser->refresh();
                        }
                    }

                    return $marketplaceUser;
                });

            } catch (\Throwable $exception) {

                report($exception);

                return back()
                    ->withErrors([
                        'email' => 'Unable to complete login. Please try again later.',
                    ])
                    ->onlyInput('email');
            }

            if (!$user) {
                return back()
                    ->withErrors([
                        'email' => 'This email is associated with another account.',
                    ])
                    ->onlyInput('email');
            }

            // Authenticate the linked Marketplace account.
            Auth::guard('marketplace')->login($user);

        } else {

            /*
            |--------------------------------------------------------------------------
            | Non-Trade Member Login
            |--------------------------------------------------------------------------
            */

            $credentials = [
                'email' => $email,
                'password' => $password,
            ];

            if (!Auth::guard('marketplace')->attempt($credentials)) {
                return back()
                    ->withErrors([
                        'email' => 'The email or password you entered is incorrect.',
                    ])
                    ->onlyInput('email');
            }

            $user = Auth::guard('marketplace')->user();
        }

        /*
        |--------------------------------------------------------------------------
        | Complete Login
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();

        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        return redirect()->intended(
            route('marketplace.buyers')
        );
    }

}
