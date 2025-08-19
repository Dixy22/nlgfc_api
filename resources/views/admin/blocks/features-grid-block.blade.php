<div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ $data['title'] ?? 'Key Features' }}</h3>
    <div class="grid grid-cols-1 {{ ($data['columns'] ?? '2') === '2' ? 'lg:grid-cols-2' : '' }} gap-6">
        @foreach(($data['features'] ?? []) as $feature)
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <div class="flex items-start mb-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center mr-4"
                         style="background-color: {{ $feature['icon_bg'] ?? '#D1FAE5' }}; color: {{ $feature['icon_color'] ?? '#059669' }};">
                        <x-dynamic-component :component="isset($feature['icon']) ? $feature['icon'] : 'heroicon-o-sparkles'" class="w-5 h-5" />
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-lg">{{ $feature['title'] ?? '' }}</h4>
                    </div>
                </div>
                <ul class="space-y-3 text-sm text-gray-600">
                    @foreach(($feature['items'] ?? []) as $item)
                        <li class="flex items-start">
                            <span class="w-2 h-2 bg-blue-400 rounded-full mt-2 mr-3 flex-shrink-0"></span>
                            {{ $item['label'] ?? '' }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>


