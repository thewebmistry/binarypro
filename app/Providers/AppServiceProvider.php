<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(app_path('Helpers/helpers.php'))) {
            require_once app_path('Helpers/helpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Custom Blade Directives for dynamic currency rendering
        Blade::directive('currency', function ($expression) {
            return "<?php echo format_currency({$expression}); ?>";
        });

        Blade::directive('currencySymbol', function () {
            return "<?php echo currency_symbol(); ?>";
        });

        Blade::directive('currencyCode', function () {
            return "<?php echo currency_code(); ?>";
        });

        // Share dynamic currency symbol and code with all Blade views via View Composer
        View::composer('*', function ($view) {
            $view->with('currencySymbol', currency_symbol());
            $view->with('currencyCode', currency_code());
        });
    }
}
