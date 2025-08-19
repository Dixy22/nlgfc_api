<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class FunctionGroupBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            // Optional heading & intro (like your "Operational Functions" section)
            [
                'type'  => 'text',
                'name'  => 'heading',
                'label' => 'Heading',
                'placeholder' => 'Operational Functions',
            ],
            [
                'type'  => 'textarea',
                'name'  => 'intro',
                'label' => 'Intro',
                'rows'  => 3,
                'placeholder' => 'The NLGFC carries out its mandate through these core functions:',
            ],

            // Card groups: title + bullet points
            [
                'type'      => 'repeater',
                'name'      => 'groups',
                'label'     => 'Function Groups',
                'min'       => 1,
                'schema'    => [
                    [
                        'type'  => 'text',
                        'name'  => 'title',
                        'label' => 'Group Title',
                        'placeholder' => 'Financial Governance',
                        'required' => true,
                    ],
                    [
                        'type'    => 'repeater',
                        'name'    => 'bullets',
                        'label'   => 'Bullets',
                        'min'     => 1,
                        'schema'  => [
                            [
                                'type'  => 'textarea',
                                'name'  => 'value',
                                'label' => 'Bullet Text',
                                'rows'  => 2,
                                'placeholder' => 'Ensure transparency, accountability, reporting…',
                                'required' => true,
                            ],
                        ],
                    ],
                ],
            ],

            // Layout options (optional)
            [
                'type'    => 'select',
                'name'    => 'columns',
                'label'   => 'Columns',
                'options' => [
                    '1' => '1 column',
                    '2' => '2 columns',
                ],
                'default' => '1',
            ],
            [
                'type'    => 'toggle',
                'name'    => 'show_icons',
                'label'   => 'Show check icons',
                'default' => true,
            ],
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.function-group-block';
    }
}
