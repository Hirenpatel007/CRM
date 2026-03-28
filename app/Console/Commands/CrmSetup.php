<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CrmSetup extends Command
{
    protected $signature = 'crm:setup';
    protected $description = 'Set up the CRM system with initial data';

    public function handle(): int
    {
        $this->info('🚀 Setting up CRM System...');
        $this->newLine();

        // Run migrations
        $this->info('📦 Running migrations...');
        $this->call('migrate', ['--force' => true]);
        $this->newLine();

        // Run seeders
        $this->info('🌱 Seeding database...');
        $this->call('db:seed', ['--force' => true]);
        $this->newLine();

        // Create storage link
        $this->info('🔗 Creating storage link...');
        $this->call('storage:link');
        $this->newLine();

        // Clear caches
        $this->info('🧹 Clearing caches...');
        $this->call('config:clear');
        $this->call('cache:clear');
        $this->call('view:clear');
        $this->call('route:clear');
        $this->newLine();

        $this->info('✅ CRM System setup complete!');
        $this->newLine();
        $this->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@crm.com', 'password'],
                ['Manager', 'manager@crm.com', 'password'],
                ['Sales Rep', 'john@crm.com', 'password'],
            ]
        );
        $this->newLine();
        $this->info('Run: php artisan serve');
        $this->info('Then visit: http://localhost:8000');

        return Command::SUCCESS;
    }
}