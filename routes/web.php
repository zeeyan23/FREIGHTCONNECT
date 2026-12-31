<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\FormController;
use Umpirsky\Country\CountryRepository;
use App\Http\Controllers\ForwardingMemberController;
use App\Http\Controllers\TraderController;
use App\Http\Controllers\TradeMemberAuthController;
use App\Http\Controllers\FreightConnectAccountController;
use App\Http\Controllers\FreightConnectAuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TradeRequirementController;
use App\Models\News;
use App\Http\Controllers\MarketplaceConversationController;
use App\Http\Controllers\MarketplaceAuthController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    $countries = include base_path('vendor/umpirsky/country-list/data/en/country.php');

    $news = News::published()
        ->latest('published_at')
        ->take(3)
        ->get();

    return view('home', compact('countries', 'news'));
});

Route::get('/request-membership/trade-partner', function () {

    $countries = include base_path('vendor/umpirsky/country-list/data/en/country.php');

    return view('membership.trade-partner', compact('countries'));

})->name('membership.trade-partner');


Route::get('/request-membership/freight-forwarding', function () {

    $countries = include base_path('vendor/umpirsky/country-list/data/en/country.php');

    return view('membership.freight-forwarding', compact('countries'));

})->name('membership.freight-forwarding');

Route::get('/search/trade-requirements', [
    TradeRequirementController::class,
    'tradeRequirements'
])->name('search.trade-requirements');

// Route::get('/search/suppliers', [
//     TradeRequirementController::class,
//     'suppliers'
// ])->name('search.suppliers');

// Route::get('/search/buyers', [
//     TradeRequirementController::class,
//     'buyers'
// ])->name('search.buyers');

Route::get('/create-account', function (Illuminate\Http\Request $request) {

    $countries = include base_path(
        'vendor/umpirsky/country-list/data/en/country.php'
    );

    return view('auth.register', [
        'countries' => $countries,
        'redirect' => $request->query('redirect'),
        'group_type_id' => $request->query('group_type_id'),
    ]);

})->name('freightconnect.register');

Route::get('/legal/external-terms', function () {
    return view('legal.external-terms');
})->name('legal.external-terms');

Route::get('/legal/external-privacy', function () {
    return view('legal.external-privacy');
})->name('legal.external-privacy');

Route::get('/legal/payment-recovery-support', function () {
    return view('legal.payment-recovery');
})->name('legal.payment-recovery');

Route::get('/legal/membership-terms', function () {
    return view('legal.membership-terms');
})->name('legal.membership-terms');

Route::get('/legal/privacy-policy', function () {
    return view('legal.privacy-policy');
})->name('legal.privacy-policy');

Route::get('/login', function (Illuminate\Http\Request $request) {
    return view('auth.login', [
        'redirect' => $request->query('redirect'),
    ]);
})->name('login');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('forgot-password');

Route::get('/reset-password', function () {
    return view('auth.reset-password');
})->name('reset-password');

Route::get('/account', function () {
    return view('account.index');
})->name('account');

Route::get('/news', [NewsController::class, 'index'])
    ->name('news.index');

Route::get('/news/{slug}', [NewsController::class, 'show'])
    ->name('news.show');


Route::prefix('marketplace')
    ->name('marketplace.')
    ->middleware('auth:marketplace')
    ->group(function () {

        
        Route::get('/', [
            TradeRequirementController::class,
            'marketplaceHome'
        ])->name('index');

        Route::get('/buyers', [
            TradeRequirementController::class,
            'buyerMarketplace'
        ])->name('buyers');

        Route::get('/seller', [
            TradeRequirementController::class,
            'sellerMarketplace'
        ])->name('seller');

        Route::get('/my-requirements', [
            TradeRequirementController::class,
            'myRequirements'
        ])->name('my-requirements');

        /*
        |--------------------------------------------------------------------------
        | Marketplace Chat
        |--------------------------------------------------------------------------
        */

        Route::post('/conversations/{type}/{requirementId}', [
            MarketplaceConversationController::class,
            'store'
        ])
            ->where([
                'type' => 'buyer|seller',
                'requirementId' => '[0-9]+'
            ])
            ->middleware('throttle:20,1')
            ->name('chat.start');

        Route::get('/conversations/{conversation}', [
            MarketplaceConversationController::class,
            'show'
        ])
            ->whereNumber('conversation')
            ->name('chat.show');
        
        Route::get('/chats', [MarketplaceConversationController::class, 'index'])
            ->name('chats.index');

        Route::post('/conversations/{conversation}/messages', [MarketplaceConversationController::class, 'sendMessage'])
            ->whereNumber('conversation')
            ->middleware('throttle:30,1')
            ->name('chat.messages.store');
        
        Route::post('/conversations/{conversation}/requirements/{conversationRequirement}/accept', [
            MarketplaceConversationController::class,
            'accept'
        ])
            ->whereNumber('conversation')
            ->whereNumber('conversationRequirement')
            ->middleware('throttle:10,1')
            ->name('chat.accept');

        Route::post('/conversations/{conversation}/requirements/{conversationRequirement}/confirm', [
            MarketplaceConversationController::class,
            'confirm',
        ])
            ->whereNumber('conversation')
            ->whereNumber('conversationRequirement')
            ->middleware('throttle:10,1')
            ->name('chat.confirm');

        
        Route::post('/conversations/{conversation}/requirements/{conversationRequirement}/reject', [
            MarketplaceConversationController::class,
            'reject',
        ])
            ->whereNumber('conversation')
            ->whereNumber('conversationRequirement')
            ->middleware('throttle:10,1')
            ->name('chat.reject');

        
        Route::post('/conversations/{conversation}/requirements/{conversationRequirement}/cancel', [
            MarketplaceConversationController::class,
            'cancel',
        ])
            ->whereNumber('conversation')
            ->whereNumber('conversationRequirement')
            ->middleware('throttle:10,1')
            ->name('chat.cancel');

        Route::post('/conversations/{conversation}/requirements/{conversationRequirement}/confirm-cancellation', [
            MarketplaceConversationController::class,
            'confirmCancellation',
        ])
            ->whereNumber('conversation')
            ->whereNumber('conversationRequirement')
            ->middleware('throttle:10,1')
            ->name('chat.confirm-cancellation');

        Route::post('/conversations/{conversation}/requirements/{conversationRequirement}/decline-cancellation', [
            MarketplaceConversationController::class,
            'declineCancellation',
        ])
            ->whereNumber('conversation')
            ->whereNumber('conversationRequirement')
            ->middleware('throttle:10,1')
            ->name('chat.decline-cancellation');

        Route::get('/conversations/{conversation}/attachments/{attachment}', [
            MarketplaceConversationController::class,
            'downloadAttachment',
        ])
            ->whereNumber('conversation')
            ->whereNumber('attachment')
            ->name('chat.attachments.download');
        
        // Additional Marketplace Requirements
        Route::get('/requirements/buyer/create', [
            TradeRequirementController::class,
            'createMarketplaceBuyer'
        ])->name('requirements.buyer.create');

        Route::post('/requirements/buyer', [
            TradeRequirementController::class,
            'storeMarketplaceBuyer'
        ])->name('requirements.buyer.store');

        Route::get('/requirements/seller/create', [
            TradeRequirementController::class,
            'createMarketplaceSeller'
        ])->name('requirements.seller.create');

        Route::post('/requirements/seller', [
            TradeRequirementController::class,
            'storeMarketplaceSeller'
        ])->name('requirements.seller.store');

    });

Route::get('/trade-member/company-logo', [TraderController::class, 'companyLogo'])
    ->middleware('auth:trade_member')
    ->name('trade-member.company-logo');
    
// POST METHODS

Route::post('/request-membership/freight-forwarding', [
    ForwardingMemberController::class,
    'store'
])->name('membership.freight-forwarding.store');

Route::post('/trader/register', [TraderController::class, 'store'])
    ->name('trader.register.store');

Route::post('/create-account', [FreightConnectAccountController::class, 'register'])
    ->name('freightconnect.register.submit');

Route::post('/login', [FreightConnectAuthController::class, 'login'])
    ->name('freightconnect.login.submit');

// TRADE MEMBER AUTHENTICATION

Route::post('/trade-member/request-otp', [
    TradeMemberAuthController::class,
    'requestOtp'
])->name('trade-member.request-otp');

Route::post('/trade-member/verify-otp', [
    TradeMemberAuthController::class,
    'verifyOtp'
])->name('trade-member.verify-otp');

// Trade Member password setup
Route::get('/trade-member/set-password/{token}', [
    TradeMemberAuthController::class,
    'showPasswordSetup'
])->middleware('throttle:10,1')
  ->name('trade-member.password.setup');

Route::post('/trade-member/set-password/{token}', [
    TradeMemberAuthController::class,
    'storePasswordSetup'
])->middleware('throttle:5,1')
  ->name('trade-member.password.setup.store');
  
// Guest Email Verification
Route::post(
    '/guest/request-email-otp',
    [TradeMemberAuthController::class, 'requestGuestOtp']
)->name('guest.email.request-otp');

Route::post(
    '/guest/verify-email-otp',
    [TradeMemberAuthController::class, 'verifyGuestOtp']
)->name('guest.email.verify-otp');

Route::post(
    '/membership/request-email-otp',
    [TradeMemberAuthController::class, 'requestMembershipOtp']
)->middleware('throttle:10,1')
  ->name('membership.email.request-otp');

Route::post(
    '/membership/verify-email-otp',
    [TradeMemberAuthController::class, 'verifyMembershipOtp']
)->middleware('throttle:10,1')
  ->name('membership.email.verify-otp');

Route::post('/trade-member/login', [
    TradeMemberAuthController::class,
    'login'
])->name('trade-member.login');

Route::post('/trade-member/logout', [
    TradeMemberAuthController::class,
    'logout'
])->middleware('auth:trade_member')
  ->name('trade-member.logout');

Route::post('/trade-supplier/store', [
    TradeRequirementController::class,
    'storeSupplier'
])->middleware('throttle:10,1')->name('trade-supplier.store');

Route::post('/trade-buyer/store', [
    TradeRequirementController::class,
    'storeBuyer'
])->middleware('throttle:10,1')->name('trade-buyer.store');

Route::post('/check-trade-member-email', [
    TradeRequirementController::class,
    'checkTradeMemberEmail'
])
    ->middleware('throttle:10,1')
    ->name('guest.email.check-trade-member');

Route::middleware('auth:freightconnect')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('freightconnect.dashboard');

    Route::post('/logout', [FreightConnectAuthController::class, 'logout'])
        ->name('freightconnect.logout');

});

Route::get('/private-files/{path}', function (string $path) {
    abort_unless(auth()->check(), 403);

    abort_if(str_contains($path, '..'), 404);

    abort_unless(Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path);
})->where('path', '.*')->middleware('auth')->name('private-files.download');

Route::get('/company-logo/{filename}', function ($filename) {

    $filename = basename($filename);

    abort_if($filename === '', 404);

    $disk = Storage::disk('local');

    $possiblePaths = [
        'trader-requirements/buyer-company-logos/' . $filename,
        'trader-requirements/seller-company-logos/' . $filename,

        // Existing Trade Member logos
        'trader-logos/' . $filename,

        // Temporary backward compatibility
        'trade-requirement-logos/' . $filename,
    ];

    foreach ($possiblePaths as $path) {
        if ($disk->exists($path)) {
            return $disk->response($path);
        }
    }

    abort(404);

})->name('company.logo');

Route::get('/marketplace/login', [MarketplaceAuthController::class, 'create'])
    ->name('marketplace.login');

Route::post('/marketplace/login', [MarketplaceAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('marketplace.login.submit');


