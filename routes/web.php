<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CommissionCycleController;
use App\Http\Controllers\Admin\CompensationPlanController;
use App\Http\Controllers\Admin\EpinManagementController;
use App\Http\Controllers\Admin\GenealogyExplorerController;
use App\Http\Controllers\Admin\KycDeskController;
use App\Http\Controllers\Admin\MemberManagementController;
use App\Http\Controllers\Admin\PackageManagementController;
use App\Http\Controllers\Admin\RankManagementController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\WithdrawalDeskController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Member\EpinController;
use App\Http\Controllers\Member\GenealogyController;
use App\Http\Controllers\Member\KycController;
use App\Http\Controllers\Member\PackageController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\WalletController;
use App\Http\Controllers\Member\WithdrawalController;
use App\Http\Middleware\EnsureActiveUser;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard or login
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('member.dashboard');
    }
    return redirect()->route('login');
});

// Web Installer
Route::get('/install', [InstallerController::class, 'index'])->name('installer.index');
Route::post('/install/setup', [InstallerController::class, 'runSetup'])->name('installer.setup');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/ajax/check-sponsor', [AuthController::class, 'checkSponsor'])->name('ajax.check-sponsor');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Member Protected Portal
Route::prefix('member')->name('member.')->middleware(['auth', EnsureActiveUser::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Genealogy Tree
    Route::get('/genealogy/binary', [GenealogyController::class, 'binaryTree'])->name('genealogy.binary');
    Route::get('/genealogy/sponsor', [GenealogyController::class, 'sponsorTree'])->name('genealogy.sponsor');
    Route::get('/genealogy/downline', [GenealogyController::class, 'downlineList'])->name('genealogy.downline');
    Route::get('/genealogy/node/{code}', [GenealogyController::class, 'getBinaryNodeApi'])->name('genealogy.node');

    // Wallets & Transfers
    Route::get('/wallets', [WalletController::class, 'index'])->name('wallets.index');
    Route::post('/wallets/transfer', [WalletController::class, 'transfer'])->name('wallets.transfer');
    Route::post('/wallets/convert', [WalletController::class, 'convert'])->name('wallets.convert');

    // E-PINs
    Route::get('/epins', [EpinController::class, 'index'])->name('epins.index');
    Route::post('/epins/generate', [EpinController::class, 'generate'])->name('epins.generate');
    Route::post('/epins/transfer', [EpinController::class, 'transfer'])->name('epins.transfer');

    // Packages & Orders
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages/purchase', [PackageController::class, 'purchase'])->name('packages.purchase');

    // Withdrawals
    Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');

    // KYC Compliance
    Route::get('/kyc', [KycController::class, 'index'])->name('kyc.index');
    Route::post('/kyc', [KycController::class, 'submit'])->name('kyc.submit');

    // Profile & Security
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/pin', [ProfileController::class, 'updatePin'])->name('profile.pin');
});

// Admin Control Center
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureActiveUser::class, EnsureAdmin::class])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Member Management
    Route::get('/members', [MemberManagementController::class, 'index'])->name('members.index');
    Route::get('/members/{id}', [MemberManagementController::class, 'show'])->name('members.show');
    Route::post('/members/{id}/status', [MemberManagementController::class, 'updateStatus'])->name('members.status');
    Route::post('/members/{id}/wallet-adjust', [MemberManagementController::class, 'adjustWallet'])->name('members.wallet-adjust');

    // Genealogy Tree Explorer
    Route::get('/genealogy', [GenealogyExplorerController::class, 'index'])->name('genealogy.index');

    // Compensation Plans
    Route::get('/compensation', [CompensationPlanController::class, 'index'])->name('compensation.index');
    Route::put('/compensation/{id}', [CompensationPlanController::class, 'update'])->name('compensation.update');

    // Packages
    Route::get('/packages', [PackageManagementController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PackageManagementController::class, 'store'])->name('packages.store');
    Route::put('/packages/{id}', [PackageManagementController::class, 'update'])->name('packages.update');

    // Commissions & Cycles
    Route::get('/commissions', [CommissionCycleController::class, 'index'])->name('commissions.index');
    Route::post('/commissions/run-cycle', [CommissionCycleController::class, 'runCycle'])->name('commissions.run-cycle');

    // Withdrawals Desk
    Route::get('/withdrawals', [WithdrawalDeskController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{id}/approve', [WithdrawalDeskController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{id}/reject', [WithdrawalDeskController::class, 'reject'])->name('withdrawals.reject');
    Route::post('/withdrawals/{id}/paid', [WithdrawalDeskController::class, 'markPaid'])->name('withdrawals.paid');

    // KYC Verification Desk
    Route::get('/kyc', [KycDeskController::class, 'index'])->name('kyc.index');
    Route::post('/kyc/{id}/approve', [KycDeskController::class, 'approve'])->name('kyc.approve');
    Route::post('/kyc/{id}/reject', [KycDeskController::class, 'reject'])->name('kyc.reject');

    // E-PINs Management
    Route::get('/epins', [EpinManagementController::class, 'index'])->name('epins.index');
    Route::post('/epins/generate', [EpinManagementController::class, 'generate'])->name('epins.generate');

    // Ranks & Rewards
    Route::get('/ranks', [RankManagementController::class, 'index'])->name('ranks.index');
    Route::post('/ranks', [RankManagementController::class, 'store'])->name('ranks.store');
    Route::put('/ranks/{id}', [RankManagementController::class, 'update'])->name('ranks.update');
    Route::post('/ranks/evaluate', [RankManagementController::class, 'triggerEvaluation'])->name('ranks.evaluate');

    // Audit Logs & Settings
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
