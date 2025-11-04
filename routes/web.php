<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Controller imports
|--------------------------------------------------------------------------
*/

// Auth
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\OnboardingController;

// Misc
use App\Http\Controllers\ChatbotOpenAIController;
use App\Http\Controllers\ProBoardController;
use App\Http\Controllers\PremiumToolsController;

// Public
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\ServiceLikeController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AvisVoteController;

// Profil Artisan (auth)
use App\Http\Controllers\ArtisanProfileController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ArtisanController as AdminArtisanController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\DemandeController as AdminDemandeController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\BankTransferController;

// Artisan area
use App\Http\Controllers\Artisan\DashboardController as ArtisanDashboardController;
use App\Http\Controllers\Artisan\JobController as ArtisanJobController;
use App\Http\Controllers\Artisan\DemandeController as ArtisanDemandeController;
use App\Http\Controllers\Artisan\ServiceController as ArtisanServiceController;
use App\Http\Controllers\Artisan\ReviewController as ArtisanReviewController;
use App\Http\Controllers\Artisan\SettingsController as ArtisanSettingsController;
use App\Http\Controllers\Artisan\ChatController as ArtisanChatController;

// Plans (artisan)
use App\Http\Controllers\Artisan\SubscriptionController as ArtisanSubscriptionController;

use App\Http\Controllers\ChatStatusController;

// ✅ Missions (ARTISAN)
use App\Http\Controllers\Artisan\MissionController as ArtisanMissionController;

// ✅ Ouverture centrale d’une notification (redirige Admin/Artisan selon contexte)
use App\Http\Controllers\OpenNotificationController;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/
Broadcast::channel('chat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('chat.thread.{userA}.{userB}', function ($user, $userA, $userB) {
    if ((int) $user->id === (int) $userA || (int) $user->id === (int) $userB) {
        return [
            'id'     => $user->id,
            'name'   => ($user->name ?? trim(($user->prenom ?? '') . ' ' . ($user->nom ?? ''))) ?: 'User #'.$user->id,
            'avatar' => $user->profile_photo_url ?? null,
        ];
    }
    return false;
});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/chatbot/reply', [ChatbotOpenAIController::class, 'reply'])->name('chatbot.reply');

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Password reset
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');

// Social login
Route::get('/auth/{provider}/redirect', [SocialAuthController::class,'redirect'])
    ->whereIn('provider', ['google','facebook'])
    ->name('oauth.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class,'callback'])
    ->whereIn('provider', ['google','facebook'])
    ->name('oauth.callback');

// Onboarding (guest)
Route::middleware('guest')->group(function () {
    Route::get('/onboarding/social',  [OnboardingController::class,'createSocial'])->name('onboarding.social');
    Route::post('/onboarding/social', [OnboardingController::class,'storeSocial'])->name('onboarding.social.store');
});

Route::view('/formules', 'pricing')->name('pricing');

// Pro/Premium boards
Route::middleware(['auth', 'plan:pro'])->get('/pro/board', [ProBoardController::class, 'index'])->name('pro.board');
Route::middleware(['auth', 'plan:premium'])->get('/premium/tools', [PremiumToolsController::class, 'index'])->name('premium.tools');

// Contact + Public services
Route::post('/contact/footer', [ContactController::class, 'footer'])->name('contact.footer');

Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{id}', [ServiceController::class, 'show'])->whereNumber('id')->name('services.show');
Route::post('/services/{service}/contact', [ServiceController::class, 'contact'])
    ->whereNumber('service')->middleware('throttle:10,1')->name('services.contact');

Route::post('/services/{id}/avis', [AvisController::class, 'store'])->name('avis.store');
Route::get('/services/{id}/avis', [AvisController::class, 'index'])->name('avis.index');

Route::post('/services/{service}/like', [ServiceLikeController::class, 'toggle'])
    ->middleware('auth')->name('services.like');

Route::get('/services/{service}/avis/more', [AvisController::class, 'loadMore'])->name('avis.more');

Route::get('/avis/load-more/{id}', [AvisController::class, 'loadMore'])->name('avis.loadMore');
Route::post('/avis/{avis}/vote', [AvisVoteController::class, 'vote'])->name('avis.vote');

Route::get('/artisans/{artisan}/avis', [ArtisanController::class, 'moreAvis'])->name('artisans.avis.more');

// ✅ add this
Route::post('/artisans/{artisan}/avis', [ArtisanController::class, 'storeAvis'])
    ->whereNumber('artisan')
    ->middleware('auth')           // optional: require login to post an avis
    // ->middleware('throttle:10,1') // optional: rate limit if you want
    ->name('artisans.avis.store');
Route::get('/artisans', [ArtisanController::class, 'index'])->name('artisans');
Route::get('/artisans/{id}', [ArtisanController::class, 'show'])->name('artisans.show');

// (optional “voir plus”)
Route::get('/artisans/{id}/avis/load', [AvisController::class, 'loadMoreForArtisan'])->name('artisans.avis.load');

Route::post('/artisans/{artisan}/contact', [ArtisanController::class, 'contact'])
    ->whereNumber('artisan')->middleware('throttle:10,1')->name('artisans.contact');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{post}', [BlogController::class,'show'])->name('blog.show');

Route::middleware('auth')->group(function () {
    Route::post('/blog/{post}/like', [BlogController::class,'toggleLike'])->name('blog.like');
    Route::post('/blog/{post}/comments', [BlogController::class,'storeComment'])->name('blog.comment.store');
});

/*
|--------------------------------------------------------------------------
| ARTISAN AREA (auth)
|--------------------------------------------------------------------------
*/
// Handy redirect
Route::middleware(['auth'])->get('/artisan', function () {
    return redirect()->route('artisan.dashboard');
});

Route::middleware(['auth' /*, 'role:artisan' */])
    ->prefix('artisan')
    ->as('artisan.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [ArtisanDashboardController::class, 'index'])->name('dashboard');

        // Profil
        Route::get('/profile/edit',  [ArtisanProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile',      [ArtisanProfileController::class, 'update'])->name('profile.update');

        // Missions (jobs)
        Route::get('/missions', [ArtisanJobController::class, 'index'])->name('jobs.index');

        // ✅ Missions CRUD
        Route::prefix('missions')->as('missions.')->group(function () {
            Route::get('/board',            [ArtisanMissionController::class, 'index'])->name('index');
            Route::get('/create',           [ArtisanMissionController::class, 'create'])->name('create');
            Route::post('/',                [ArtisanMissionController::class, 'store'])->name('store');
            Route::get('/{mission}',        [ArtisanMissionController::class, 'show'])->name('show');
            Route::get('/{mission}/edit',   [ArtisanMissionController::class, 'edit'])->name('edit');
            Route::put('/{mission}',        [ArtisanMissionController::class, 'update'])->name('update');
            Route::delete('/{mission}',     [ArtisanMissionController::class, 'destroy'])->name('destroy');
            Route::post('/{mission}/start',    [ArtisanMissionController::class, 'start'])->name('start');
            Route::post('/{mission}/complete', [ArtisanMissionController::class, 'complete'])->name('complete');
        });

        // Demandes
        Route::get('/demandes', [ArtisanDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [ArtisanDemandeController::class, 'show'])
            ->whereNumber('demande')->name('demandes.show');
        Route::patch('/demandes/{demande}/status', [ArtisanDemandeController::class, 'updateStatus'])
            ->whereNumber('demande')->name('demandes.updateStatus');
        Route::delete('/demandes/{demande}', [ArtisanDemandeController::class, 'destroy'])
            ->whereNumber('demande')->name('demandes.destroy');

        // ✅ Services (create/store enforce quota)
        Route::get('/services',                [ArtisanServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create',         [ArtisanServiceController::class, 'create'])->middleware('quota')->name('services.create');
        Route::post('/services',               [ArtisanServiceController::class, 'store'])->middleware('quota')->name('services.store');
        Route::get('/services/{service}/edit', [ArtisanServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}',      [ArtisanServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}',   [ArtisanServiceController::class, 'destroy'])->name('services.destroy');

        // Reviews
        Route::get('/reviews', [ArtisanReviewController::class, 'index'])->name('reviews.index');

        // Settings
        Route::get('/settings',              [ArtisanSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/preferences', [ArtisanSettingsController::class, 'updatePreferences'])->name('settings.updatePreferences');
        Route::post('/settings/password',    [ArtisanSettingsController::class, 'updatePassword'])->name('settings.updatePassword');

        // Messages (Chat)
        Route::get('/messages', [ArtisanChatController::class, 'index'])->name('messages.index');
        Route::get('/messages/thread/{admin}', [ArtisanChatController::class, 'thread'])
            ->whereNumber('admin')->name('messages.thread');
        Route::post('/messages/send', [ArtisanChatController::class, 'send'])->name('messages.send');
        // Also allow edit/delete (present in one file)
        Route::put('/messages/{message}', [ArtisanChatController::class, 'update'])->name('messages.update');
        Route::patch('/messages/{message}', [ArtisanChatController::class, 'update'])->name('messages.update');
        Route::delete('/messages/{message}', [ArtisanChatController::class, 'destroy'])->name('messages.destroy');

        // Plan (pricing page in dashboard)
        Route::get('/plan', [ArtisanSubscriptionController::class, 'index'])->name('plan.index');
        Route::get('/payments/bank/{plan}', [ArtisanSubscriptionController::class, 'start'])
            ->where('plan', 'pro|premium')->name('bank.start');

        // ✅ Page “Voir tout” (ARTISAN)
        Route::get('/notifications', [NotificationController::class, 'page'])->name('notifications.page');
    });

/*
|--------------------------------------------------------------------------
| Chat message status (delivered / read)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/chat/messages/{message}/delivered', [ChatStatusController::class, 'delivered'])
        ->name('chat.status.delivered');
    Route::post('/chat/messages/{message}/read', [ChatStatusController::class, 'read'])
        ->name('chat.status.read');
});

/*
|--------------------------------------------------------------------------
| ✅ Missions (global)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/missions',                [ArtisanMissionController::class, 'index'])->name('missions.index');
    Route::get('/missions/create',         [ArtisanMissionController::class, 'create'])->name('missions.create');
    Route::post('/missions',               [ArtisanMissionController::class, 'store'])->name('missions.store');
    Route::get('/missions/{mission}',      [ArtisanMissionController::class, 'show'])->name('missions.show');
    Route::get('/missions/{mission}/edit', [ArtisanMissionController::class, 'edit'])->name('missions.edit');
    Route::put('/missions/{mission}',      [ArtisanMissionController::class, 'update'])->name('missions.update');
    Route::delete('/missions/{mission}',   [ArtisanMissionController::class, 'destroy'])->name('missions.destroy');
});

/*
|--------------------------------------------------------------------------
| 🔔 Notifications pour l’utilisateur courant (artisan/admin/etc.)
|   Utilisées par les dashboards via AJAX (polling) + page “Voir tout”.
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/me/notifications',              [NotificationController::class, 'index'])->name('me.notifications.index');
    Route::post('/me/notifications/read-all',    [NotificationController::class, 'markAllRead'])->name('me.notifications.readAll');
    Route::get('/me/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('me.notifications.unreadCount');

    // ✅ Page “Voir tout” (utilisateur courant – artisan/admin)
    Route::get('/me/notifications/list', [NotificationController::class, 'page'])->name('me.notifications.page');

    // ✅ Ouverture d’une notification (unique, sans doublon) + contrainte UUID
   Route::get('/n/{notification}', OpenNotificationController::class)
    ->where('notification', '[A-Za-z0-9-]+')
    ->name('notifications.open');


});

/*
|--------------------------------------------------------------------------
| AUTH GUEST ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::redirect('/', '/admin/dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Artisans
        Route::get('/artisans',               [AdminArtisanController::class, 'index'])->name('artisans.index');
        Route::delete('/artisans/{artisan}',  [AdminArtisanController::class, 'destroy'])->name('artisans.destroy');

        // Clients
        Route::get('/clients',             [AdminClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/{client}',    [AdminClientController::class, 'show'])
            ->whereNumber('client')->name('clients.show');
        Route::delete('/clients/{client}', [AdminClientController::class, 'destroy'])->name('clients.destroy');

        // Demandes
        Route::get('/demandes',               [AdminDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}',     [AdminDemandeController::class, 'show'])
            ->whereNumber('demande')->name('demandes.show');
        Route::delete('/demandes/{demande}',  [AdminDemandeController::class, 'destroy'])
            ->whereNumber('demande')->name('demandes.destroy');

        // Messages
        Route::get('/messages',                   [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}',         [AdminMessageController::class, 'show'])
            ->whereNumber('message')->name('messages.show');
        Route::post('/messages/{message}/toggle', [AdminMessageController::class, 'toggleRead'])
            ->whereNumber('message')->name('messages.toggle');
        Route::delete('/messages/{message}',      [AdminMessageController::class, 'destroy'])
            ->whereNumber('message')->name('messages.destroy');

        // Services
        Route::get('/services',               [AdminServiceController::class, 'index'])->name('services.index');
        Route::delete('/services/{service}',  [AdminServiceController::class, 'destroy'])->name('services.destroy');

        // Settings
        Route::get('/settings',       [SettingController::class, 'index'])->name('settings.index');
        Route::get('/settings/edit',  [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings',      [SettingController::class, 'update'])->name('settings.update');

        // Blog (admin)
        Route::prefix('blog')->as('blog.')->group(function () {
            Route::get('/',            [BlogPostController::class, 'index'])->name('index');
            Route::get('/create',      [BlogPostController::class, 'create'])->name('create');
            Route::post('/',           [BlogPostController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [BlogPostController::class, 'edit'])->name('edit');
            Route::put('/{post}',      [BlogPostController::class, 'update'])->name('update');
            Route::delete('/{post}',   [BlogPostController::class, 'destroy'])->name('destroy');
        });

        // ✅ Chat (ADMIN)
        Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
        Route::get('/chat/thread/{artisan}', [AdminChatController::class, 'thread'])
            ->whereNumber('artisan')->name('chat.thread');
        Route::post('/chat/send', [AdminChatController::class, 'send'])->name('chat.send');
        // Edit/Delete chat messages
        Route::put('/chat/messages/{message}', [AdminChatController::class, 'update'])->name('chat.messages.update');
        Route::patch('/chat/messages/{message}', [AdminChatController::class, 'update'])->name('chat.messages.update');
        Route::delete('/chat/messages/{message}', [AdminChatController::class, 'destroy'])->name('chat.messages.destroy');

        // Notifications (admin) — JSON + counters
        Route::get('/notifications',              [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/read-all',    [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unreadCount');

        // ✅ Page “Voir tout” (admin)
        Route::get('/notifications/list', [NotificationController::class, 'page'])->name('notifications.page');

        // Bank transfers (kept here under admin guard)
        Route::get('/virements', [BankTransferController::class, 'index'])->name('virements.index');
        Route::post('/virements/{virement}/approve', [BankTransferController::class, 'approve'])->name('virements.approve');
        Route::post('/virements/{virement}/reject',  [BankTransferController::class, 'reject'])->name('virements.reject');
    });

// Default Laravel auth routes (optional)
require __DIR__.'/auth.php';
