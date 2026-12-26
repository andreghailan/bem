<?php

namespace App\Providers;

use App\Models\Anggota;
use App\Models\Artikel;
use App\Models\Aspirasi;
use App\Models\BemSetting;
use App\Models\Departemen;
use App\Models\Galeri;
use App\Models\InstagramPost;
use App\Models\KalenderKegiatan;
use App\Models\Kementerian;
use App\Models\Layanan;
use App\Models\LpjReport;
use App\Models\NilaiUtama;
use App\Models\ProgramKerja;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Observers\DashboardFeatureObserver;
use Illuminate\Foundation\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        $request = $this->app->make(\Illuminate\Http\Request::class);
        // Keep generated links and Vite assets on the public proxy host.
        $forwardedHost = $request->headers->get('X-Forwarded-Host');
        $forwardedProto = $request->headers->get('X-Forwarded-Proto');
        $host = $forwardedHost
            ? trim(explode(',', $forwardedHost)[0])
            : $request->getHttpHost();
        $scheme = $forwardedProto
            ? trim(explode(',', $forwardedProto)[0])
            : $request->getScheme();

        if ($host !== '') {
            URL::forceRootUrl($scheme.'://'.$host);
            URL::forceScheme($scheme);
        }

        $this->app->make(Vite::class)->createAssetPathsUsing(
            fn (string $path): string => '/'.ltrim($path, '/')
        );

        foreach ([
            Kementerian::class,
            Departemen::class,
            User::class,
            Project::class,
            Task::class,
            Aspirasi::class,
            BemSetting::class,
            NilaiUtama::class,
            ProgramKerja::class,
            Anggota::class,
            Layanan::class,
            Artikel::class,
            Galeri::class,
            InstagramPost::class,
            KalenderKegiatan::class,
            LpjReport::class,
        ] as $modelClass) {
            $modelClass::observe(DashboardFeatureObserver::class);
        }

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            // Check if we already have it to avoid duplicate queries, or just use first() 
            // since we're using a small database it's usually fine, but cache is better
            static $setting = null;
            if ($setting === null) {
                try {
                    $setting = \App\Models\BemSetting::first();
                } catch (\Exception $e) {
                    $setting = new \App\Models\BemSetting(); // fallback if table doesn't exist
                }
            }
            $view->with('setting', $setting);
        });
    }
}
