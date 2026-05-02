<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use App\Models\Story;
class AppServiceProvider extends ServiceProvider
{
  /**
   * Bootstrap any application services.
   *
   * @return void
   */
public function boot()
{
    Schema::defaultStringLength(191); // Required for older MySQL versions
    Paginator::useBootstrap();        // Laravel pagination styling

    // Fetch active stories
    $stories = Story::where('is_active', true)
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->get();

    // Share globally with all views
    view()->share('globalStories', $stories);
}


  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    //
  }
}
