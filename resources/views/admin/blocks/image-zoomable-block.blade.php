{{-- Zoomable image with Download (Alpine.js) --}}
@php
  $src        = $data['src']        ?? null;
  $alt        = $data['alt']        ?? 'Image';
  $download   = $data['download']   ?? true;
  $downloadAs = $data['download_as']?? 'image.png';
@endphp

@if($src)
  <div
    x-data="{ zoom: 100, loaded: false }"
    class="bg-white rounded-lg shadow border border-gray-200"
  >
    <div class="flex justify-between items-center p-3 border-b border-gray-200">
      <div class="flex space-x-2">
        <div class="flex items-center space-x-1 bg-gray-100 rounded-md px-2">
          <button
            @click="if(zoom > 50) zoom -= 25"
            :disabled="zoom <= 50"
            class="p-1 text-gray-700 disabled:opacity-50"
            type="button"
            aria-label="Zoom out"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
            </svg>
          </button>
          <span class="text-sm" x-text="zoom + '%'"></span>
          <button
            @click="if(zoom < 200) zoom += 25"
            :disabled="zoom >= 200"
            class="p-1 text-gray-700 disabled:opacity-50"
            type="button"
            aria-label="Zoom in"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </button>
        </div>
      </div>

      @if($download)
        <button
          type="button"
          @click="
            const a = document.createElement('a');
            a.href = '{{ $src }}';
            a.download = '{{ $downloadAs }}';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
          "
          class="flex items-center space-x-1 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
          </svg>
          <span class="text-sm">Download</span>
        </button>
      @endif
    </div>

    <div class="relative overflow-hidden h-96">
      <div
        class="absolute inset-0 flex items-center justify-center transition-transform duration-200"
        :style="'transform: scale(' + (zoom/100) + '); transform-origin: center;'"
      >
        <img
          src="{{ $src }}"
          alt="{{ $alt }}"
          class="max-w-full max-h-full object-contain"
          @load="loaded = true"
        />
      </div>

      <div x-show="!loaded" class="absolute inset-0 flex items-center justify-center">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
    </div>
  </div>
@endif
