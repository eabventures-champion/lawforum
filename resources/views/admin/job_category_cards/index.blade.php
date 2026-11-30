@extends('layouts.admin')

@section('title', 'Legal Job Category Cards')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Legal Job Category Cards</h1>
        <p class="page-subtitle">Manage, edit, reorder, and add legal job vacancy category cards displayed on the public <a href="{{ route('jobs.index') }}" target="_blank" style="color: var(--primary-color); text-decoration: underline;">Jobs Board (/jobs)</a>.</p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('jobs.index') }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
        </a>
        <a href="{{ route('admin.job-category-cards.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-plus"></i> Add New Category Card
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success-color); color: var(--success-color); padding: 16px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Summary Metric Badges -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Categories</span>
        <div style="font-size: 24px; font-weight: 800; color: #fff; margin-top: 4px;">{{ $cards->count() }}</div>
    </div>
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Active on Frontend</span>
        <div style="font-size: 24px; font-weight: 800; color: #10b981; margin-top: 4px;">{{ $cards->where('is_active', true)->count() }}</div>
    </div>
    <div style="background: var(--card-bg, rgba(17, 24, 39, 0.6)); border: 1px solid var(--border-color); padding: 16px 20px; border-radius: 12px;">
        <span style="font-size: 12px; color: var(--text-secondary); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Hidden / Inactive</span>
        <div style="font-size: 24px; font-weight: 800; color: #ef4444; margin-top: 4px;">{{ $cards->where('is_active', false)->count() }}</div>
    </div>
</div>

<div class="card-table">
    <div class="table-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 class="table-title">All Job Vacancy Cards</h2>
        <span style="color: var(--text-secondary); font-size: 13px;">Sorted by Display Order</span>
    </div>

    <table class="custom-table">
        <thead>
            <tr>
                <th style="width: 70px;">Order</th>
                <th style="width: 80px;">Icon</th>
                <th>Category Title</th>
                <th>Description / Target Roles</th>
                <th style="width: 130px;">Status</th>
                <th style="width: 180px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cards as $card)
                <tr>
                    <td style="font-weight: 700; color: #0f766e; text-align: center;">
                        #{{ $card->sort_order }}
                    </td>
                    <td>
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: {{ $card->bg_color ?: 'rgba(15, 118, 110, 0.15)' }}; color: {{ $card->color ?: '#0f766e' }}; display: flex; align-items: center; justify-content: center; font-size: 19px; border: 1px solid rgba(255, 255, 255, 0.08);">
                            <i class="{{ $card->icon ?: 'fa-solid fa-briefcase' }}"></i>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: #fff; font-size: 15px;">{{ $card->title }}</div>
                        @if($card->link_url)
                            <small style="color: var(--text-secondary); font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-link" style="font-size: 10px;"></i> {{ $card->link_url }}
                            </small>
                        @endif
                    </td>
                    <td style="color: var(--text-secondary); font-size: 13.5px; max-width: 320px;">
                        {{ $card->description ?: '—' }}
                    </td>
                    <td>
                        <form action="{{ route('admin.job-category-cards.toggle', $card->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="badge" style="cursor: pointer; border: none; font-size: 12px; padding: 5px 10px; border-radius: 6px; {{ $card->is_active ? 'background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3);' : 'background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3);' }}" title="Click to toggle status">
                                @if($card->is_active)
                                    <i class="fa-solid fa-circle-check" style="margin-right: 4px;"></i> Active
                                @else
                                    <i class="fa-solid fa-circle-xmark" style="margin-right: 4px;"></i> Hidden
                                @endif
                            </button>
                        </form>
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.job-category-cards.edit', $card->id) }}" class="btn btn-secondary btn-action" style="padding: 6px 12px; font-size: 12px;">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.job-category-cards.destroy', $card->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category card ({{ $card->title }})?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action" style="padding: 6px 12px; font-size: 12px;">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 48px;">
                        <i class="fa-solid fa-briefcase" style="font-size: 36px; color: var(--primary-color); margin-bottom: 12px; display: block;"></i>
                        No job category cards found. Click "Add New Category Card" to add your first card!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
