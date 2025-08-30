<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use App\Models\Video;
use App\Models\LANews;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Category;
use App\Models\Division;
use App\Models\Document;
use App\Models\LAReport;
use App\Models\Department;
use Filament\Tables\Table;
use PhpParser\Comment\Doc;
use App\Policies\PostPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use App\Policies\VideoPolicy;
use App\Models\LocalAuthority;
use App\Policies\LANewsPolicy;
use App\Models\BoardOfDirector;
use App\Policies\PartnerPolicy;
use App\Policies\ProjectPolicy;
use App\Models\DocumentCategory;
use App\Policies\CategoryPolicy;
use App\Policies\DivisionPolicy;
use App\Policies\DocumentPolicy;
use App\Policies\LAReportPolicy;
use App\Models\ProcurementNotice;
use App\Policies\DepartmentPolicy;
use Illuminate\Support\Facades\DB;
use App\Models\ExecutiveManagement;
use Illuminate\Support\Facades\Gate;
use App\Policies\LocalAuthorityPolicy;
use App\Policies\BoardOfDirectorPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Policies\DocumentCategoryPolicy;
use App\Policies\ProcurementNoticePolicy;
use App\Policies\ExecutiveManagementPolicy;
use BezhanSalleh\FilamentShield\FilamentShield;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        BoardOfDirector::class => BoardOfDirectorPolicy::class,
        ExecutiveManagement::class => ExecutiveManagementPolicy::class,
        Category::class => CategoryPolicy::class,
        DocumentCategory::class => DocumentCategoryPolicy::class,
        Department::class => DepartmentPolicy::class,
        Division::class => DivisionPolicy::class,
        Document::class => DocumentPolicy::class,
        Partner::class => PartnerPolicy::class,
        Post::class => PostPolicy::class,
        Project::class => ProjectPolicy::class,
        ProcurementNotice::class => ProcurementNoticePolicy::class,
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        LocalAuthority::class => LocalAuthorityPolicy::class,
        LAReport::class => LAReportPolicy::class,
        LANews::class => LANewsPolicy::class,
        Video::class => VideoPolicy::class,



    ];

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
        $this->configurePolicies();

        $this->configureDB();

        $this->configureModels();

        $this->configureFilament();
    }

    private function configurePolicies(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }

    private function configureDB(): void
    {
        DB::prohibitDestructiveCommands($this->app->environment('production'));
    }

    private function configureModels(): void
    {
        Model::preventAccessingMissingAttributes();

        Model::unguard();
    }

    private function configureFilament(): void
    {
        FilamentShield::prohibitDestructiveCommands(app()->isProduction());

        Table::configureUsing(fn(Table $table) => $table->paginationPageOptions([10, 25, 50]));
    }
}
