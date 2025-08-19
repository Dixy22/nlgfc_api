<section class="prose max-w-none">
    @if(!empty($block['heading']) || !empty($block['intro']))
        <div class="mb-10">
            @if(!empty($block['heading']))
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">{{ $block['heading'] }}</h3>
            @endif
            @if(!empty($block['intro']))
                <p class="text-gray-700">{{ $block['intro'] }}</p>
            @endif
        </div>
    @endif

    @php
        $cols = ($block['columns'] ?? '1') === '2' ? 'md:grid-cols-2' : 'md:grid-cols-1';
        $showIcons = (bool)($block['show_icons'] ?? true);
    @endphp

    <div class="space-y-6 {{ $cols === 'md:grid-cols-2' ? 'grid md:grid-cols-2 gap-6 space-y-0' : '' }}">
        @foreach(($block['groups'] ?? []) as $group)
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:border-blue-200 transition-colors">
                @if(!empty($group['title']))
                    <h4 class="font-medium text-gray-900 mb-2">{{ $group['title'] }}</h4>
                @endif>

                <ul class="space-y-2 text-gray-700">
                    @foreach(($group['bullets'] ?? []) as $b)
                        <li class="flex items-start">
                            @if($showIcons)
                                <span class="flex-shrink-0 mt-1 mr-2 text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                            @endif
                            <span>{{ $b['value'] ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>
