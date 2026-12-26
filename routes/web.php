<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\Auth\ForgoutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\BudgetItemController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/logon', [LoginController::class, 'logon'])->name('logon');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/created-register', [RegisterController::class, 'store'])->name('created-register');

Route::get('/forgout/{code?}', [ForgoutController::class, 'index'])->name('forgout');
Route::post('/send-reset-link', [ForgoutController::class, 'store'])->name('send-reset-link');
Route::post('/reset-password/{code}', [ForgoutController::class, 'update'])->name('reset-password');

Route::middleware(['auth'])->group(function () {

    Route::redirect('/app', '/orcamentos')->name('app');

    Route::get('/orcamentos', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/orcamentos', [BudgetController::class, 'store'])->name('budgets.store');
    Route::patch('/orcamentos/{budget}', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/orcamentos/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    Route::get('/arquivados', [BudgetController::class, 'archived'])->name('budgets.archived');
    Route::post('/orcamentos/{budget}/copiar', [BudgetController::class, 'copy'])->name('budgets.copy');
    Route::post('/orcamentos/{budget}/arquivar', [BudgetController::class, 'archive'])->name('budgets.archive');
    Route::post('/orcamentos/{budget}/desarquivar', [BudgetController::class, 'unarchive'])->name('budgets.unarchive');

    Route::post('/orcamentos/{budget}/itens', [BudgetItemController::class, 'store'])->name('items.store');
    Route::patch('/itens/{item}', [BudgetItemController::class, 'update'])->name('items.update');
    Route::delete('/itens/{item}', [BudgetItemController::class, 'destroy'])->name('items.destroy');

    Route::post('/itens/{item}/lancamentos', [EntryController::class, 'store'])->name('entries.store');
    Route::patch('/lancamentos/{entry}', [EntryController::class, 'update'])->name('entries.update');
    Route::delete('/lancamentos/{entry}', [EntryController::class, 'destroy'])->name('entries.destroy');

    Route::post('/carteiras', [WalletController::class, 'store'])->name('wallets.store');
    Route::patch('/carteiras/{wallet}', [WalletController::class, 'update'])->name('wallets.update');
    Route::delete('/carteiras/{wallet}', [WalletController::class, 'destroy'])->name('wallets.destroy');

    Route::post('/categorias', [CategoryController::class, 'store'])->name('categories.store');
    Route::patch('/categorias/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorias/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/orcamentos/{budget}/relatorio', [ReportController::class, 'budget'])->name('budgets.report');

    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
});