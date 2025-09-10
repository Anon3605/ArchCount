<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Project;
use App\Models\Entry;
use App\Models\Announcement;
use App\Policies\ProjectPolicy;
use App\Policies\EntryPolicy;
use App\Policies\AnnouncementPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    // public function boot(): void
    // {
    //     Gate::policy(Project::class, ProjectPolicy::class);
    //     Gate::policy(Entry::class, EntryPolicy::class);
    //     Gate::policy(Announcement::class, AnnouncementPolicy::class);
    // }
    protected $policies = [
    Project::class => ProjectPolicy::class,
    Entry::class => EntryPolicy::class,
    Announcement::class => AnnouncementPolicy::class,
    ];
}
