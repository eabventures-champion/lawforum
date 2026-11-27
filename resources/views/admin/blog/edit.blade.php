@extends('layouts.admin')

@section('title', 'Edit Blog Post: ' . $post->title)

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Edit Blog Article</h1>
        <p class="page-subtitle">Editing post by <strong>{{ $post->author_name }}</strong> ({{ $post->author_role }})</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-regular fa-eye"></i> View on Blog
        </a>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-left"></i> Back to Blog Articles
        </a>
    </div>
</div>

@include('blog._form', [
    'post' => $post,
    'categories' => $categories,
    'formAction' => route('admin.blog.update', $post->id),
    'formMethod' => 'PUT',
    'uploadUrl' => route('admin.blog.upload-image'),
    'cancelUrl' => route('admin.blog.index'),
    'isAdmin' => true,
])
@endsection
