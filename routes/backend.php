<?php

use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')
    ->name('dashboard')
    ->group(function () {
        Route::get('/', App\Livewire\Dashboard\Dashboard::class);
        Route::prefix('disability')
            ->name('.disability.')
            ->group(function () {
                Route::get('/group', App\Livewire\Disability\Group::class)->name('group');
                Route::get('/type', App\Livewire\Disability\Type::class)->name('type');
                Route::prefix('applicant')
                    ->name('applicant.')
                    ->group(function () {
                        Route::get('/', App\Livewire\Disability\Applicants\ApplicantIndex::class)->name('index');
                        Route::get('/create', App\Livewire\Disability\Applicants\ApplicantForm::class)->name('create');
                        Route::get('/{applicant}/show', App\Livewire\Disability\Applicants\ApplicantShow::class)->name('show');
                        Route::get('/{id}/edit', App\Livewire\Disability\Applicants\ApplicantForm::class)->name('edit');

                    });
            });

        Route::get('/provinces', App\Livewire\Admin\Province::class)->name('.province');
        Route::get('/districts', App\Livewire\Admin\Districts::class)->name('.district');
        Route::get('/municipalities', App\Livewire\Admin\Municipalities::class)->name('.municipality');
        Route::get('/wards', App\Livewire\Admin\Wards::class)->name('.ward');
        Route::get('/roles', App\Livewire\Roles\Role::class)->name('.role');

        Route::prefix('customers')
            ->name('.customers.')
            ->group(function () {
                Route::get('/', App\Livewire\Customers\Customer::class)->name('index');
                Route::get('/create', App\Livewire\Customers\CustomerForm::class)->name('create');
                Route::get('/{customer}/show', App\Livewire\Customers\CustomerShow::class)->name('show');
                Route::get('/{id}/edit', App\Livewire\Customers\CustomerForm::class)->name('edit');

            });

        Route::prefix('users')
            ->name('.users.')
            ->group(function () {
                Route::get('/', App\Livewire\Users\User::class)->name('index');
                Route::get('/create', App\Livewire\Users\UserForm::class)->name('create');
                Route::get('/{user}/show', App\Livewire\Users\UserShow::class)->name('show');

            });



    });
