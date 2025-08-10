<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InstallProject extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install:project {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the project by running migrations and seeders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $projectName = $this->argument('name');
        
        $this->info("Installing project: {$projectName}");
        
        try {
            // Run migrations
            $this->info('Running database migrations...');
            Artisan::call('migrate:fresh');
            $this->info('✓ Migrations completed successfully');
            
            // Run seeders
            $this->info('Running database seeders...');
            Artisan::call('db:seed');
            $this->info('✓ Seeders completed successfully');
            
            // Generate JWT secret if not exists
            if (!config('jwt.secret')) {
                $this->info('Generating JWT secret...');
                Artisan::call('jwt:secret');
                $this->info('✓ JWT secret generated');
            }
            
            $this->info("🎉 Project '{$projectName}' has been installed successfully!");
            $this->info('You can now start using the API endpoints.');
            
        } catch (\Exception $e) {
            $this->error('❌ Installation failed: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
