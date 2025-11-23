<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use App\Models\ProjectStatus;
use Filament\Widgets\ChartWidget;

class ProjectsByStatusChart extends ChartWidget
{
    public function getHeading(): string
    {
        $user = auth()->user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;
        return $isDIO ? 'Projects by Status (Your District)' : 'Projects by Status';
    }

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $user = auth()->user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;

        // For DIO users, count projects that have stats for their local authority
        if ($isDIO) {
            $statuses = ProjectStatus::withCount(['projects' => function ($query) {
                $query->byAuthority();
            }])->get();
        } else {
            $statuses = ProjectStatus::withCount('projects')->get();
        }
        
        $labels = $statuses->pluck('name')->toArray();
        $data = $statuses->pluck('projects_count')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Projects',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',  // Blue
                        'rgba(16, 185, 129, 0.8)',  // Green
                        'rgba(245, 158, 11, 0.8)',  // Yellow
                        'rgba(239, 68, 68, 0.8)',   // Red
                        'rgba(139, 92, 246, 0.8)',  // Purple
                    ],
                    'borderColor' => [
                        'rgba(59, 130, 246, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(239, 68, 68, 1)',
                        'rgba(139, 92, 246, 1)',
                    ],
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }
}

