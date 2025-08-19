<div>
    {{-- Admin preview (simple) --}}
    @if(($data['show_header'] ?? true))
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-5 border-b border-blue-200">
            <h2 class="text-2xl font-bold text-gray-900 mb-1">
                {{ $data['title'] ?? 'Project Title' }}
            </h2>
            @if(!empty($data['label']))
                <div class="text-sm text-blue-600">{{ strtoupper($data['label']) }}</div>
            @endif
        </div>
    @endif

    <div class="p-6 prose max-w-none">
        {!! $data['body'] ?? '' !!}
    </div>
</div>


