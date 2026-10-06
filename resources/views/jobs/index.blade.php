@extends('layouts.forum_portal')

@section('title', 'Legal Job Vacancy Categories - Legals Forum')

@section('content')
<style>
    .jobs-container {
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
        padding: 40px 16px 60px 16px;
    }
    .jobs-categories-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
        margin-bottom: 40px;
    }
    .job-category-card {
        background: var(--card-bg, rgba(17, 24, 39, 0.7));
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));
        border-radius: 18px;
        padding: 26px 20px 22px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        text-decoration: none;
        color: inherit;
    }
    .job-category-card:hover {
        transform: translateY(-4px);
        border-color: rgba(245, 158, 11, 0.4);
        box-shadow: 0 12px 30px -8px rgba(0, 0, 0, 0.5);
    }
    .job-category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 0;
        border-top: 26px solid #f59e0b;
        border-right: 26px solid transparent;
        z-index: 1;
    }
    .job-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 16px;
    }
    .job-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 8px 0;
        line-height: 1.35;
    }
    .job-card-desc {
        color: var(--text-secondary, #94a3b8);
        font-size: 13.5px;
        line-height: 1.5;
        margin: 0;
    }
    @media (max-width: 1060px) {
        .jobs-categories-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 768px) {
        .jobs-categories-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
    }
    @media (max-width: 480px) {
        .jobs-categories-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="jobs-container">

    <!-- Badge -->
    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b; padding: 6px 18px; border-radius: 100px; font-size: 13px; font-weight: 700; margin-bottom: 22px; text-transform: uppercase; letter-spacing: 0.5px;">
        <i class="fa-solid fa-briefcase"></i> Legal Job Vacancy Categories • In Development
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
        <div style="margin-bottom: 18px;">
            <a href="{{ route('admin.job-category-cards.index') }}" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.35); color: #60a5fa; padding: 6px 18px; border-radius: 100px; font-size: 13px; font-weight: 600; text-decoration: none;">
                <i class="fa-solid fa-gear"></i> Manage Job Cards in Admin
            </a>
        </div>
    @endif

    <h1 style="font-size: 2.7rem; font-weight: 900; font-family: var(--font-heading); color: #fff; margin-bottom: 14px; letter-spacing: -1px; line-height: 1.2;">
        Legals Forum <span style="background: linear-gradient(135deg, #f59e0b 0%, #3b82f6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Jobs Board</span>
    </h1>

    <p style="color: var(--text-secondary); font-size: 16px; max-width: 780px; margin: 0 auto 44px auto; line-height: 1.6;">
        Explore opportunities across the legal sector &bull; Designed for students, firms, and job seekers. Connecting Ghana’s premier law firms, corporate legal departments, and judicial institutions with top legal talent.
    </p>

    <!-- Dynamic 12 Legal Job Vacancy Categories Grid -->
    <div class="jobs-categories-grid">
        @forelse($cards as $card)
            @if($card->link_url)
                <a href="{{ $card->link_url }}" class="job-category-card">
            @else
                <div class="job-category-card">
            @endif

                <div class="job-icon-wrap" style="background: {{ $card->bg_color ?: 'rgba(245, 158, 11, 0.15)' }}; color: {{ $card->color ?: '#f59e0b' }};">
                    <i class="{{ $card->icon ?: 'fa-solid fa-briefcase' }}"></i>
                </div>

                <h3 class="job-card-title">{{ $card->title }}</h3>

                @if($card->description)
                    <p class="job-card-desc">{{ $card->description }}</p>
                @endif

            @if($card->link_url)
                </a>
            @else
                </div>
            @endif
        @empty
            <div style="grid-column: 1 / -1; padding: 48px; background: var(--card-bg, rgba(17, 24, 39, 0.7)); border-radius: 18px; border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08)); color: var(--text-secondary, #94a3b8);">
                <i class="fa-solid fa-briefcase" style="font-size: 36px; color: var(--gold, #f59e0b); margin-bottom: 14px; display: block;"></i>
                <div style="font-size: 16px; font-weight: 600; color: #fff; margin-bottom: 6px;">No Job Categories Found</div>
                <p style="margin: 0; font-size: 14px;">The job vacancy categories are currently being updated. Please check back shortly!</p>
            </div>
        @endforelse
    </div>

    <!-- Bottom Footer Tagline (from flyer) -->
    <div style="margin-bottom: 28px;">
        <div style="display: inline-flex; align-items: center; gap: 10px; background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(245, 158, 11, 0.35); color: #cbd5e1; padding: 10px 24px; border-radius: 100px; font-size: 13.5px; font-weight: 600; letter-spacing: 0.3px; box-shadow: 0 4px 16px rgba(0,0,0,0.3);">
            <i class="fa-solid fa-briefcase" style="color: #f59e0b; font-size: 13px;"></i>
            <span>Stay updated &bull; Apply now &bull; Build your legal career</span>
        </div>
    </div>

    <!-- Back to Hub -->
    <div>
        <a href="/" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 255, 255, 0.08); color: #fff; padding: 12px 28px; border-radius: 100px; font-weight: 600; font-size: 14px; text-decoration: none; transition: background 0.2s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.15)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.08)'">
            <i class="fa-solid fa-house"></i> Return to Homepage
        </a>
    </div>

</div>
@endsection
