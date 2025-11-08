@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <x-breadcrumb :items="[['label' => 'Quản trị']]" />
        
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Quản trị</h1>
            <p class="text-gray-600">Chào mừng đến khu vực quản trị</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold opacity-90">Tổng bài viết</h3>
                    <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ \App\Models\Article::count() }}</p>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold opacity-90">Tổng người dùng</h3>
                    <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ \App\Models\User::count() }}</p>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold opacity-90">Người dùng mới</h3>
                    <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ \App\Models\User::where('created_at', '>=', now()->subMonth())->count() }}</p>
                <p class="text-sm opacity-80 mt-1">trong tháng qua</p>
            </div>
        </div>

        <!-- Info Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-100">
                        <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Chào mừng đến khu vực quản trị!</h3>
                    <p class="text-gray-600 mb-6">Bạn đã đăng nhập với quyền quản trị viên. Từ đây bạn có thể quản lý các bài viết và người dùng.</p>
                    
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Các tính năng đã được triển khai:
                        </h4>
                        <ul class="grid grid-cols-2 gap-3 text-sm">
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> Validation với Form Request và Custom Rule
                            </li>
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> Upload và quản lý ảnh bài viết
                            </li>
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> Middleware CheckAdmin
                            </li>
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> Authentication với Breeze
                            </li>
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> Authorization với Policy
                            </li>
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> CSRF Protection
                            </li>
                            <li class="flex items-center text-gray-700">
                                <span class="mr-2 text-green-600">✓</span> Rate Limiting (Throttle)
                            </li>
                        </ul>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('articles.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Xem bài viết
                        </a>
                        <a href="{{ route('articles.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tạo bài viết mới
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
