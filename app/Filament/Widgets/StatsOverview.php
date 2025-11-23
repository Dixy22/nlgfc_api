<?php

namespace App\Filament\Widgets;

use App\Models\Document;
use App\Models\LANews;
use App\Models\LAProjectsStat;
use App\Models\LAReport;
use App\Models\LocalAuthority;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use App\Models\Vacancy;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;

        $stats = [
            Stat::make('Total Projects', Project::byAuthority()->count())
                ->description($isDIO ? 'Projects in your district' : 'All projects in the system')
                ->descriptionIcon('heroicon-m-folder')
                ->color('primary')
                ->chart($this->getProjectsChartData()),

            Stat::make('Total Posts', Post::byAuthority()->count())
                ->description($isDIO ? 'Posts from your district' : 'All published and draft posts')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->chart($this->getPostsChartData()),

            Stat::make('LA News', LANews::byAuthority()->count())
                ->description($isDIO ? 'News from your district' : 'All local authority news')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('warning'),

            Stat::make('LA Reports', LAReport::byAuthority()->count())
                ->description($isDIO ? 'Reports from your district' : 'All local authority reports')
                ->descriptionIcon('heroicon-m-document-chart-bar')
                ->color('info'),

            Stat::make('Project Stats', LAProjectsStat::byAuthority()->count())
                ->description($isDIO ? 'Project stats from your district' : 'All project statistics')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),
        ];

        // Only show Documents and Vacancies stats for NLGFC users
        if (!$isDIO) {
            $stats[] = Stat::make('Total Documents', Document::byAuthority()->count())
                ->description('All uploaded documents')
                ->descriptionIcon('heroicon-m-document-duplicate')
                ->color('info')
                ->chart($this->getDocumentsChartData());

            $stats[] = Stat::make('Active Vacancies', Vacancy::byAuthority()->where('status', 'active')->count())
                ->description('Currently open positions')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('danger');
        }

        // Only show Users and Local Authorities stats for NLGFC users
        if (!$isDIO) {
            $stats[] = Stat::make('Total Users', User::count())
                ->description('All system users')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning');

            $stats[] = Stat::make('Local Authorities', LocalAuthority::count())
                ->description('Registered local authorities')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('danger');
        }

        return $stats;
    }

    protected function getProjectsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = Project::byAuthority()->whereDate('created_at', $date->format('Y-m-d'))->count();
        }
        return $data;
    }

    protected function getPostsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = Post::byAuthority()->whereDate('created_at', $date->format('Y-m-d'))->count();
        }
        return $data;
    }

    protected function getDocumentsChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = Document::byAuthority()->whereDate('created_at', $date->format('Y-m-d'))->count();
        }
        return $data;
    }
}

