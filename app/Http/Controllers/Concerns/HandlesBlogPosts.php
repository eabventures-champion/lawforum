<?php

namespace App\Http\Controllers\Concerns;

use App\BlogPost;
use App\Services\BlogHtmlSanitizer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Shared create/update logic for blog posts, used by the user dashboard (researchers, lawyers, students)
 * and the admin dashboard.
 */
trait HandlesBlogPosts
{
    protected function validateBlogPost(Request $request): array
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'content'          => 'nullable|string|max:2000000',
            'excerpt'          => 'nullable|string|max:500',
            'blog_category_id' => 'nullable|integer|exists:blog_categories,id',
            'tags'             => 'nullable|string|max:500',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'remove_cover'     => 'nullable|boolean',
            'meta_title'       => 'nullable|string|max:120',
            'meta_description' => 'nullable|string|max:300',
            'published_at'     => 'nullable|date',
            'action'           => 'required|in:draft,publish',
            // Ads consent must be explicitly confirmed when publishing
            'show_ads'         => 'required_if:action,publish|nullable|in:0,1',
            'is_featured'      => 'nullable|boolean',
        ], [
            'show_ads.required_if' => 'Please confirm whether this blog post should display ads before publishing.',
            'cover_image.max'      => 'The cover image may not be larger than 4MB.',
        ]);

        if ($data['action'] === 'publish' && mb_strlen(BlogPost::plainText($data['content'] ?? '')) < 50) {
            throw ValidationException::withMessages([
                'content' => 'Your post needs at least 50 characters of content before it can be published.',
            ]);
        }

        return $data;
    }

    /**
     * Fill & save the post from validated request data.
     */
    protected function saveBlogPost(Request $request, BlogPost $post, array $data, bool $asAdmin): BlogPost
    {
        $isNew = !$post->exists;

        if ($isNew) {
            $post->user_id = auth()->id();
        }

        $post->title = trim($data['title']);

        // Slug stays stable once a post has gone live so shared links don't break
        if ($isNew || (!$post->isLive() && $post->isDirty('title'))) {
            $post->slug = BlogPost::uniqueSlug($post->title, $post->id);
        }

        $content = BlogHtmlSanitizer::clean($data['content'] ?? '');
        $post->content = $content;
        $post->excerpt = trim((string) ($data['excerpt'] ?? '')) !== ''
            ? trim($data['excerpt'])
            : Str::limit(BlogPost::plainText($content), 220);
        $post->reading_time = BlogPost::estimateReadingTime($content);
        $post->blog_category_id = $data['blog_category_id'] ?? null;
        $post->tags = $this->parseBlogTags($data['tags'] ?? '');
        $post->meta_title = $data['meta_title'] ?? null;
        $post->meta_description = $data['meta_description'] ?? null;

        // Cover image handling
        if ($request->boolean('remove_cover') && $post->cover_image) {
            $this->deleteBlogFile($post->cover_image);
            $post->cover_image = null;
        }
        if ($request->hasFile('cover_image')) {
            if ($post->cover_image) {
                $this->deleteBlogFile($post->cover_image);
            }
            $post->cover_image = $this->storeBlogImage($request->file('cover_image'), 'covers');
        }

        $scheduledAt = !empty($data['published_at']) ? Carbon::parse($data['published_at']) : null;
        $lockedByAdmin = $post->isHidden() && !$asAdmin;

        if ($data['action'] === 'publish') {
            if (!$lockedByAdmin) {
                $post->status = BlogPost::STATUS_PUBLISHED;
            }
            $post->show_ads = (string) $data['show_ads'] === '1';
            $post->ads_confirmed_at = now();
            $post->published_at = $scheduledAt ?: ($post->published_at && $post->published_at->isPast() ? $post->published_at : now());
        } else {
            if (!$lockedByAdmin) {
                $post->status = BlogPost::STATUS_DRAFT;
            }
            $post->published_at = $scheduledAt ?: $post->published_at;
        }

        if ($asAdmin) {
            $post->is_featured = $request->boolean('is_featured');
        }

        $post->save();

        return $post;
    }

    protected function parseBlogTags(?string $raw): array
    {
        return collect(preg_split('/[,#]+/', (string) $raw))
            ->map(fn ($t) => Str::limit(trim(preg_replace('/\s+/', ' ', $t)), 40, ''))
            ->filter()
            ->unique(fn ($t) => mb_strtolower($t))
            ->take(10)
            ->values()
            ->all();
    }

    /**
     * Store an uploaded image under /public/uploads/blog/{sub} and return the relative path.
     */
    protected function storeBlogImage($file, string $sub): string
    {
        $dir = BlogPost::UPLOAD_DIR . '/' . $sub;
        $absolute = public_path($dir);
        if (!File::isDirectory($absolute)) {
            File::makeDirectory($absolute, 0755, true);
        }
        $name = date('Ymd') . '_' . Str::random(20) . '.' . strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $file->move($absolute, $name);
        return $dir . '/' . $name;
    }

    protected function deleteBlogFile(?string $relative): void
    {
        if (!$relative || !Str::startsWith($relative, BlogPost::UPLOAD_DIR . '/')) {
            return;
        }
        $path = public_path($relative);
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    /**
     * AJAX endpoint used by the editor for inline images.
     */
    public function uploadImage(Request $request)
    {
        abort_unless(auth()->check() && auth()->user()->canWriteBlog(), 403);

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        $path = $this->storeBlogImage($request->file('image'), 'content');

        return response()->json(['url' => asset($path)]);
    }
}
