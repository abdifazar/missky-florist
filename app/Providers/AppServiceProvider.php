<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use App\Models\Chat;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pagination menggunakan Tailwind
        Paginator::useTailwind();

        View::composer('*', function ($view) {

            $cartCount = 0;
            $unreadMessages = 0; // default agar tidak error

            if (Auth::check()) {

                $cartCount = Cart::where(
                    'user_id',
                    Auth::id()
                )->sum('quantity');

                // nanti diganti query pesan belum dibaca
                $unreadMessages = 0;

        if (Auth::check()) {

            // untuk user
            if (Auth::user()->role === 'user') {

                $unreadMessages = Chat::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
            }
        }
            }

            $view->with([
                'cartCount'      => $cartCount,
                'unreadMessages' => $unreadMessages,
            ]);
        });
    }
}