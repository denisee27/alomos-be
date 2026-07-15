<?php

namespace App\Providers;

use Google\Cloud\BigQuery\BigQueryClient;
use Illuminate\Support\ServiceProvider;

class BigQueryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(BigQueryClient::class, function ($app) {
            // $keyFileName = env('GOOGLE_APPLICATION_CREDENTIALS');
            // $keyFilePath = base_path($keyFileName);
            // if (!file_exists($keyFilePath)) {
            //     throw new \Exception("File kunci Google tidak ditemukan di path: " . $keyFilePath);
            // }

            return new BigQueryClient(
                // [
                //     'projectId' => env('GOOGLE_PROJECT_ID'),
                //     'keyFilePath' => $keyFilePath,
                // ]
            );
        });
    }
}