<?php

namespace App\Providers;

use App\Contracts\BookRepository;
use App\Repositories\EloquentBookRepository;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BookRepository::class, EloquentBookRepository::class);
    }
}
