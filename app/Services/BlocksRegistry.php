<?php
namespace App\Services;

class BlocksRegistry
{
    public static function all(): array
    {
        return [
            [
                'type_key' => 'sectionHeader',
                'label'    => 'Section Header',
                'defaults' => ['title' => 'Title', 'subtitle' => ''],
                'fields'   => [
                    ['name' => 'title', 'type' => 'text', 'label' => 'Title', 'rules' => 'required|string|max:200'],
                    ['name' => 'subtitle', 'type' => 'text', 'label' => 'Subtitle'],
                    ['name' => 'id', 'type' => 'text', 'label' => 'Anchor id']
                ],
            ],
            [
                'type_key' => 'iconStatement',
                'label'    => 'Icon Statement',
                'defaults' => ['id'=>null,'icon'=>'bolt','heading'=>'','text'=>''],
                'fields'   => [
                    ['name' => 'id', 'type' => 'text', 'label' => 'Anchor id'],
                    ['name' => 'icon', 'type' => 'select', 'label' => 'Icon', 'options' => ['bolt','lightbulb','eye','shield','users']],
                    ['name' => 'heading', 'type' => 'text', 'label' => 'Heading', 'rules' => 'required|string|max:120'],
                    ['name' => 'text', 'type' => 'textarea', 'label' => 'Text', 'rules' => 'required|string']
                ],
            ],
            [
                'type_key' => 'valuesGrid',
                'label'    => 'Values Grid',
                'defaults' => ['heading'=>'','subtitle'=>'','items'=>[]],
                'fields'   => [
                    ['name' => 'heading', 'type' => 'text', 'label' => 'Heading'],
                    ['name' => 'subtitle', 'type' => 'text', 'label' => 'Subtitle'],
                    ['name' => 'items', 'type' => 'repeater', 'label' => 'Values', 'fields' => [
                        ['name' => 'icon', 'type' => 'select', 'label' => 'Icon', 'options' => ['check','lightbulb','eye','users','shield']],
                        ['name' => 'title', 'type' => 'text', 'label' => 'Title', 'rules' => 'required|string|max:120'],
                        ['name' => 'text', 'type' => 'text', 'label' => 'Text', 'rules' => 'nullable|string|max:220'],
                    ]]
                ],
            ],
            [
                'type_key' => 'iconBulletList',
                'label'    => 'Icon Bullet List',
                'defaults' => ['id'=>null,'items'=>[]],
                'fields'   => [
                    ['name' => 'id', 'type' => 'text', 'label' => 'Anchor id'],
                    ['name' => 'items', 'type' => 'repeater', 'label' => 'Items', 'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['name' => 'text', 'type' => 'textarea', 'label' => 'Text'],
                    ]]
                ],
            ],
            [
                'type_key' => 'orgBoard',
                'label'    => 'Board (Chair + Members)',
                'defaults' => ['id'=>'board','chair'=>['name'=>'','position'=>'','image'=>''],'members'=>[]],
                'fields'   => [
                    ['name' => 'id', 'type' => 'text', 'label' => 'Anchor id'],
                    ['name' => 'chair', 'type' => 'group', 'label' => 'Chair', 'fields' => [
                        ['name' => 'name','type'=>'text','label'=>'Name'],
                        ['name' => 'position','type'=>'text','label'=>'Position'],
                        ['name' => 'image','type'=>'image','label'=>'Image'],
                    ]],
                    ['name' => 'members', 'type' => 'repeater', 'label' => 'Members', 'fields' => [
                        ['name' => 'name','type'=>'text','label'=>'Name'],
                        ['name' => 'position','type'=>'text','label'=>'Position'],
                        ['name' => 'image','type'=>'image','label'=>'Image'],
                    ]]
                ],
            ],
            [
                'type_key' => 'orgExecutive',
                'label'    => 'Executive (Leader + Directors)',
                'defaults' => ['id'=>'management','leader'=>['name'=>'','position'=>'','image'=>''],'directors'=>[]],
                'fields'   => [
                    ['name' => 'id','type'=>'text','label'=>'Anchor id'],
                    ['name' => 'leader','type'=>'group','label'=>'Leader','fields'=>[
                        ['name'=>'name','type'=>'text','label'=>'Name'],
                        ['name'=>'position','type'=>'text','label'=>'Position'],
                        ['name'=>'image','type'=>'image','label'=>'Image'],
                    ]],
                    ['name' => 'directors','type'=>'repeater','label'=>'Directors','fields'=>[
                        ['name'=>'name','type'=>'text','label'=>'Name'],
                        ['name'=>'position','type'=>'text','label'=>'Position'],
                        ['name'=>'image','type'=>'image','label'=>'Image'],
                    ]]
                ],
            ],
            [
                'type_key' => 'divisionCardsGrid',
                'label'    => 'Division Cards Grid',
                'defaults' => ['items'=>[]],
                'fields'   => [
                    ['name' => 'items', 'type'=>'repeater','label'=>'Cards','fields'=>[
                        ['name'=>'title','type'=>'text','label'=>'Title'],
                        ['name'=>'text','type'=>'textarea','label'=>'Text'],
                        ['name'=>'tone','type'=>'select','label'=>'Header tone','options'=>['dark','light']],
                        ['name'=>'wide','type'=>'select','label'=>'Span 2 columns?','options'=>['no','yes']],
                    ]]
                ],
            ],
            [
                'type_key' => 'imageZoomer',
                'label'    => 'Image with Zoom',
                'defaults' => ['id'=>'structure','src'=>'','downloadName'=>'image.png','min'=>50,'max'=>200,'step'=>25,'start'=>100],
                'fields'   => [
                    ['name'=>'id','type'=>'text','label'=>'Anchor id'],
                    ['name'=>'src','type'=>'image','label'=>'Image'],
                    ['name'=>'downloadName','type'=>'text','label'=>'Download filename'],
                    ['name'=>'min','type'=>'number','label'=>'Min %'],
                    ['name'=>'max','type'=>'number','label'=>'Max %'],
                    ['name'=>'step','type'=>'number','label'=>'Step %'],
                    ['name'=>'start','type'=>'number','label'=>'Start %'],
                ],
            ],
        ];
    }

    public static function map(): array
    {
        return collect(self::all())->keyBy('type_key')->toArray();
    }
}
