@extends('layouts.user')

@section('title', 'Edit Blog Post: ' . $post->title)

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #fff; margin: 0; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-pen-to-square" style="color: #3b82f6;"></i> Edit Blog Article
        </h1>
        <p style="color: var(--text-secondary); font-size: 13.5px; margin: 4px 0 0;">
            Editing "{{ $post->title }}"
        </p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-regular fa-eye"></i> View on Blog
        </a>
        <a href="{{ route('accounts.blog.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-left"></i> Back to My Posts
        </a>
    </div>
</div>

@include('blog._form', [
    'post' => $post,
    'categories' => $categories,
    'formAction' => route('accounts.blog.update', $post->id),
    'formMethod' => 'PUT',
    'uploadUrl' => route('accounts.blog.upload-image'),
    'cancelUrl' => route('accounts.blog.index'),
    'isAdmin' => false,
])
@endsection
