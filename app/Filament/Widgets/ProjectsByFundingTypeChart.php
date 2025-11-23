<?php

namespace App\Filament\Widgets;

use App\Models\FundingType;
use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectsByFundingTypeChart extends ChartWidget
{
    public function getHeading(): string
    {
        $user = auth()->user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;
        return $isDIO ? 'Projects by Funding Type (Your District)' : 'Projects by Funding Type';
    }

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $user = auth()->user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;

        // For DIO users, count projects that have stats for their local authority
        if ($isDIO) {
            $fundingTypes = FundingType::withCount(['projects' => function ($query) {
                $query->byAuthority();
            }])->get();
        } else {
            $fundingTypes = FundingType::withCount('projects')->get();
        }
        
        $labels = $fundingTypes->pluck('name')->toArray();
        $data = $fundingTypes->pluck('projects_count')->toArray();

        // If no data, return empty structure
        if (empty($data) || array_sum($data) === 0) {
            return [
                'datasets' => [
                    [
                        'label' => 'Projects',
                        'data' => [],
                        'backgroundColor' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Projects',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',  // Blue
                        'rgba(16, 185, 129, 0.8)',  // Green
                        'rgba(245, 158, 11, 0.8)',  // Yellow
                    ],
                    'borderColor' => [
                        'rgba(59, 130, 246, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'right',
                ],
                'tooltip' => [
                    'enabled' => true,
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}

