@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <x-breadcrumb>Bài viết</x-breadcrumb>
        
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Danh sách bài viết</h1>
            <p class="text-gray-600">Khám phá các bài viết mới nhất</p>
        </div>

        @if($articles->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Chưa có bài viết nào</h3>
                <p class="text-gray-600 mb-6">Hãy là người đầu tiên tạo bài viết!</p>
                @auth
                    <a href="{{ route('articles.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tạo bài viết đầu tiên
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                        Đăng ký để viết bài
                    </a>
                @endauth
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden group">
                        @if($article->image_path)
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ asset('storage/' . $article->image_path) }}" 
                                     alt="Ảnh minh hoạ" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            </div>
                        @endif
                        
                        <div class="p-6">
                            <div class="mb-3">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                                </h3>
                                <p class="text-gray-600 line-clamp-3 text-sm">{{ Str::limit(strip_tags($article->body), 120) }}</p>
                            </div>
                            
                            @if($article->tags)
                                <div class="mb-4 flex flex-wrap gap-2">
                                    @foreach(explode(',', $article->tags) as $tag)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            @endif
                            
                            <div class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="font-medium">{{ $article->user->name }}</span>
                                </div>
                                <span>{{ $article->created_at->format('d/m/Y') }}</span>
                            </div>
                            
                            <div class="mt-4">
                                <a href="{{ route('articles.show', $article) }}" 
                                   class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium group/link">
                                    Đọc thêm
                                    <svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($articles->hasPages())
                <div class="mt-8">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
