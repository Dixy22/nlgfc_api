<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Post;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PostsByCategoryChart extends ChartWidget
{
    public function getHeading(): string
    {
        $user = auth()->user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;
        return $isDIO ? 'Posts by Category (Your District)' : 'Posts by Category';
    }

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $user = auth()->user();
        $isDIO = !$user->is_nlgfc && $user->local_authority_id;

        // For DIO users, count posts from their local authority
        if ($isDIO) {
            $categories = Category::withCount(['posts' => function ($query) {
                $query->byAuthority();
            }])->get();
        } else {
            $categories = Category::withCount('posts')->get();
        }
        
        $labels = $categories->pluck('name')->toArray();
        $data = $categories->pluck('posts_count')->toArray();

        // If no data, return empty structure
        if (empty($data) || array_sum($data) === 0) {
            return [
                'datasets' => [
                    [
                        'label' => 'Posts',
                        'data' => [],
                        'backgroundColor' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        // Generate colors dynamically
        $colors = $this->generateColors(count($labels));

        return [
            'datasets' => [
                [
                    'label' => 'Posts',
                    'data' => $data,
                    'backgroundColor' => $colors['background'],
                    'borderColor' => $colors['border'],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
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

    private function generateColors(int $count): array
    {
        $baseColors = [
            ['bg' => 'rgba(59, 130, 246, 0.8)', 'border' => 'rgba(59, 130, 246, 1)'],   // Blue
            ['bg' => 'rgba(16, 185, 129, 0.8)', 'border' => 'rgba(16, 185, 129, 1)'],   // Green
            ['bg' => 'rgba(245, 158, 11, 0.8)', 'border' => 'rgba(245, 158, 11, 1)'],   // Yellow
            ['bg' => 'rgba(239, 68, 68, 0.8)', 'border' => 'rgba(239, 68, 68, 1)'],     // Red
            ['bg' => 'rgba(139, 92, 246, 0.8)', 'border' => 'rgba(139, 92, 246, 1)'],   // Purple
            ['bg' => 'rgba(236, 72, 153, 0.8)', 'border' => 'rgba(236, 72, 153, 1)'],  // Pink
            ['bg' => 'rgba(14, 165, 233, 0.8)', 'border' => 'rgba(14, 165, 233, 1)'],  // Sky
            ['bg' => 'rgba(34, 197, 94, 0.8)', 'border' => 'rgba(34, 197, 94, 1)'],    // Emerald
        ];

        $background = [];
        $border = [];

        for ($i = 0; $i < $count; $i++) {
            $color = $baseColors[$i % count($baseColors)];
            $background[] = $color['bg'];
            $border[] = $color['border'];
        }

        return [
            'background' => $background,
            'border' => $border,
        ];
    }
}

