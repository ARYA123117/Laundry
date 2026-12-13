<?php
namespace App\Providers;
use Illuminate\Support\Facades\{Blade, View};
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        \Carbon\Carbon::setLocale('id');
        Blade::directive('rp', fn ($e) => "<?php echo 'Rp '.number_format((float) ($e),0,',','.'); ?>");
        View::composer('*', fn ($v) => $v->with('u', auth()->user()));
    }
}
