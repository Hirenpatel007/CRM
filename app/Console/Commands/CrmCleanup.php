<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Activity;
use Carbon\Carbon;

class CrmCleanup extends Command
{
    protected $signature = 'crm:cleanup {--days=90 : Days to keep activity logs}';
    protected $description = 'Clean up old activity logs and temporary data';

    public function handle(): int
    {
        $days = $this->option('days');

        $this->info("🧹 Cleaning up data older than {$days} days...");

        // Clean old activities
        $deletedActivities = Activity::where('created_at', '<', Carbon::now()->subDays($days))->delete();
        $this->info("   Deleted {$deletedActivities} old activity records.");

        // Clean soft-deleted records older than 30 days
        $models = [
            \App\Models\Contact::class,
            \App\Models\Company::class,
            \App\Models\Lead::class,
            \App\Models\Deal::class,
            \App\Models\Task::class,
            \App\Models\Note::class,
        ];

        foreach ($models as $model) {
            $count = $model::onlyTrashed()
                ->where('deleted_at', '<', Carbon::now()->subDays(30))
                ->forceDelete();
            $modelName = class_basename($model);
            $this->info("   Permanently deleted {$count} trashed {$modelName} records.");
        }

        $this->info('✅ Cleanup complete!');

        return Command::SUCCESS;
    }
}