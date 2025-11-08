{{-- resources/views/articles/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tạo bài viết mới</h2>
    
    <form action="{{ route('articles.store') }}" method="post">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                   id="title" name="title" value="{{ old('title') }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="body" class="form-label">Nội dung</label>
            <textarea class="form-control @error('body') is-invalid @enderror" 
                      id="body" name="body" rows="5">{{ old('body') }}</textarea>
            @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="tags" class="form-label">Tags</label>
            <input type="text" class="form-control" id="tags" name="tags" value="{{ old('tags') }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection