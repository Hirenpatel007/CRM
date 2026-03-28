<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('crm:stats', function () {
    $this->info('📊 CRM Statistics:');
    $this->table(
        ['Metric', 'Count'],
        [
            ['Users', \App\Models\User::count()],
            ['Contacts', \App\Models\Contact::count()],
            ['Companies', \App\Models\Company::count()],
            ['Leads', \App\Models\Lead::count()],
            ['Deals', \App\Models\Deal::count()],
            ['Tasks', \App\Models\Task::count()],
            ['Notes', \App\Models\Note::count()],
            ['Activities', \App\Models\Activity::count()],
        ]
    );
})->purpose('Display CRM statistics');