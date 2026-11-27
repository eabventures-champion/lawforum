@extends('layouts.user')

@section('title', 'Write New Blog Post')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #fff; margin: 0; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-pen-nib" style="color: #3b82f6;"></i> Create New Blog Article
        </h1>
        <p style="color: var(--text-secondary); font-size: 13.5px; margin: 4px 0 0;">
            Draft your analysis, add legal tags, and publish directly to the Legals Forum Blog.
        </p>
    </div>
    <a href="{{ route('accounts.blog.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
        <i class="fa-solid fa-arrow-left"></i> Back to My Posts
    </a>
</div>

@include('blog._form', [
    'post' => $post,
    'categories' => $categories,
    'formAction' => route('accounts.blog.store'),
    'formMethod' => 'POST',
    'uploadUrl' => route('accounts.blog.upload-image'),
    'cancelUrl' => route('accounts.blog.index'),
    'isAdmin' => false,
])
@endsection
