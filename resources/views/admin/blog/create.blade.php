@extends('layouts.admin')

@section('title', 'Write Editorial Blog Post')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Write New Blog Article</h1>
        <p class="page-subtitle">Publish official editorial pieces, analysis, case summaries or announcements.</p>
    </div>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
        <i class="fa-solid fa-arrow-left"></i> Back to Blog Articles
    </a>
</div>

@include('blog._form', [
    'post' => $post,
    'categories' => $categories,
    'formAction' => route('admin.blog.store'),
    'formMethod' => 'POST',
    'uploadUrl' => route('admin.blog.upload-image'),
    'cancelUrl' => route('admin.blog.index'),
    'isAdmin' => true,
])
@endsection
