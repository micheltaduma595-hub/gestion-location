<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialActivityController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\LocataireController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalAssistantController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SiteLogoController; // 👈 Importation du contrôleur de contact
use App\Http\Controllers\SitePageImageController;
use App\Http\Controllers\UserController;
use App\Models\House;
use App\Support\SitePageImages;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $houses = House::where('status', 'disponible')->latest()->get();

    return view('welcome', compact('houses'));
})->name('home');

// Nouvelles pages séparées
Route::get('/services', function () {
    return view('services', ['serviceImages' => SitePageImages::forPage('services')]);
})->name('services');

Route::get('/apropos', function () {
    return view('apropos', ['aboutImages' => SitePageImages::forPage('apropos')]);
})->name('apropos');

// 👇 Routes pour la page de contact et le traitement du formulaire (GET et POST)
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::post('/assistant-locatif', RentalAssistantController::class)
    ->middleware('throttle:5,1')
    ->name('rental-assistant.ask');

// Tableau de bord redirigé vers le DashboardController
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/dashboard/{section}', [DashboardController::class, 'index'])
    ->whereIn('section', ['reservations', 'locations', 'paiements'])
    ->middleware(['auth', 'verified'])
    ->name('client.dashboard.section');

// Routes protégées par l'authentification
Route::middleware('auth')->group(function () {
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/annual-report', [FinancialActivityController::class, 'index'])->name('annual-report.index');
    Route::post('/annual-report', [FinancialActivityController::class, 'store'])->name('annual-report.store');

    Route::get('/settings/logo', [SiteLogoController::class, 'edit'])->name('site-logo.edit');
    Route::post('/settings/logo', [SiteLogoController::class, 'update'])->name('site-logo.update');
    Route::delete('/settings/logo', [SiteLogoController::class, 'destroy'])->name('site-logo.destroy');
    Route::get('/settings/page-images', [SitePageImageController::class, 'edit'])->name('site-page-images.edit');
    Route::post('/settings/page-images', [SitePageImageController::class, 'update'])->name('site-page-images.update');

    // Gestion du profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestion des maisons (CRUD complet)
    Route::resource('houses', HouseController::class);

    // Route permettant à un client connecté de choisir/réserver une maison depuis la page d'accueil
    Route::post('/houses/{house}/choisir', [HouseController::class, 'clientChoisir'])->name('houses.client.choisir');

    // Gestion des locataires (CRUD complet)
    Route::resource('locataires', LocataireController::class);
    Route::get('locataires/export/pdf', [LocataireController::class, 'exportPdf'])
        ->name('locataires.export.pdf');

    // Routes spécifiques pour l'attribution des maisons à un locataire
    Route::get('locataires/{locataire}/attribuer', [LocataireController::class, 'attribuerMaisonForm'])->name('locataires.attribuer.form');
    Route::post('locataires/{locataire}/attribuer', [LocataireController::class, 'attribuerMaison'])->name('locataires.attribuer');

    // Gestion des utilisateurs (CRUD complet pour l'administration)
    Route::post('/users/{user}/send-password-reset', [UserController::class, 'sendPasswordResetLink'])->name('users.send-password-reset');
    Route::resource('users', UserController::class);

    // Gestion complète de la Caisse
    Route::resource('payments', PaymentController::class);

    // Gestion des contrats de bail
    Route::resource('leases', LeaseController::class)->except(['show']);

    // Réclamations locataires et suivi de maintenance
    Route::get('/maintenance-requests', [MaintenanceRequestController::class, 'index'])->name('maintenance-requests.index');
    Route::get('/maintenance-requests/create', [MaintenanceRequestController::class, 'create'])->name('maintenance-requests.create');
    Route::post('/maintenance-requests', [MaintenanceRequestController::class, 'store'])->name('maintenance-requests.store');
    Route::patch('/maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])->name('maintenance-requests.update');
    Route::delete('/maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'destroy'])->name('maintenance-requests.destroy');

    // Route spécifique pour l'impression du reçu de loyer
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'show'])->name('payments.receipt');
});

require __DIR__.'/auth.php';
