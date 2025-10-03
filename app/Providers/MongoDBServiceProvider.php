<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class MongoDBServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        // Merge MongoDB configuration
        $this->mergeConfigFrom(
            __DIR__.'/../../config/database.php', 'database.connections.mongodb'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        // Publish configuration
        $this->publishes([
            __DIR__.'/../../config/database.php' => config_path('database.php'),
        ], 'config');

        // Add MongoDB connection
        $this->app->singleton('mongodb', function ($app) {
            $config = $app->make('config');
            
            $connection = [
                'driver' => 'mongodb',
                'dsn' => $config->get('database.connections.mongodb.dsn', ''),
                'host' => $config->get('database.connections.mongodb.host', '127.0.0.1'),
                'port' => $config->get('database.connections.mongodb.port', 27017),
                'database' => $config->get('database.connections.mongodb.database', 'laravel'),
                'username' => $config->get('database.connections.mongodb.username', ''),
                'password' => $config->get('database.connections.mongodb.password', ''),
                'options' => $config->get('database.connections.mongodb.options', [
                    'database' => 'admin',
                    'ssl' => true,
                ]),
            ];

            // If DSN is set, use it instead of individual parameters
            if (!empty($connection['dsn'])) {
                unset($connection['host'], $connection['port']);
            }

            return new \Jenssegers\Mongodb\Connection($connection);
        });
    }
}
