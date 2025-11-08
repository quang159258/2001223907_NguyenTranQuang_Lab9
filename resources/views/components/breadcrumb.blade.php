<div class="flex items-center text-sm text-gray-500 mb-4">
    <a href="{{ url('/') }}" class="hover:text-gray-700 transition-colors">Trang chủ</a>
    @if(isset($items))
        @foreach($items as $item)
            <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            @if(isset($item['url']))
                <a href="{{ $item['url'] }}" class="hover:text-gray-700 transition-colors">{{ $item['label'] }}</a>
            @else
                <span class="text-gray-700 font-medium">{{ $item['label'] }}</span>
            @endif
        @endforeach
    @else
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
        </svg>
        <span class="text-gray-700 font-medium">{{ $slot }}</span>
    @endif
</div>

