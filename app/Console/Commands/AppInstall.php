<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AppInstall extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the application (Migrate, Seed, Key Generate, NPM Build)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting installation...');

        $this->info('Generating Application Key...');
        $this->call('key:generate');

        $this->info('Migrating Database...');
        $this->call('migrate:fresh', ['--force' => true]);

        $this->info('Seeding Database...');
        $this->call('db:seed', ['--force' => true]);

        $this->info('Installing Node Dependencies & Building Assets...');
        // Using passthru to show output and ensure it runs
        passthru('npm install && npm run build');

        $this->info('Installation Complete!');
        $this->info('--------------------------------------');
        $this->info('Admin URL: ' . url('/admin'));
        $this->info('Super Admin: admin@admin.com');
        $this->info('Password: password');
        $this->info('--------------------------------------');
    }
}
