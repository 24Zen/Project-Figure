<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use MongoDB\Client as MongoClient;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
public function register(): void
{
    $host = env('MONGO_HOST','127.0.0.1');
    $port = env('MONGO_PORT',27017);
    $user = env('MONGO_USER');
    $pass = env('MONGO_PASS');

    $uri = ($user && $pass)
      ? "mongodb://{$user}:{$pass}@{$host}:{$port}"
      : "mongodb://{$host}:{$port}";

    $this->app->singleton(MongoClient::class, fn() => new MongoClient($uri));
}

}
