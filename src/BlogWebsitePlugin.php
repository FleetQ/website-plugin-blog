<?php

namespace FleetQ\WebsitePluginBlog;

use FleetQ\PluginSdk\Contracts\FleetPlugin;
use FleetQ\PluginSdk\Contracts\WebsiteBlockProvider;

/**
 * Provides blog layout blocks for post listings and individual post pages.
 * Blog posts are WebsitePages with page_type = 'post'.
 * The post list block fetches posts from the Public API at runtime.
 */
class BlogWebsitePlugin implements FleetPlugin, WebsiteBlockProvider
{
    public function getId(): string
    {
        return 'website-blog';
    }

    public function getName(): string
    {
        return 'Website Blog';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function register(): void {}

    public function boot(): void {}

    public function getBlocks(): array
    {
        return [
            'fleetq-blog-hero' => [
                'label' => 'Blog Header',
                'category' => 'Blog',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>',
                'content' => '<section class="py-16 px-6 bg-white border-b border-gray-200"><div class="max-w-4xl mx-auto"><span class="text-blue-600 text-sm font-semibold uppercase tracking-wider">Blog</span><h1 class="text-4xl font-bold text-gray-900 mt-2 mb-4">Latest Articles</h1><p class="text-xl text-gray-600">Insights, tutorials, and updates from our team.</p></div></section>',
            ],
            'fleetq-blog-post-list' => [
                'label' => 'Post Grid (Dynamic)',
                'category' => 'Blog',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>',
                'content' => '<section class="py-12 px-6 bg-white" data-fleetq-post-list><div class="max-w-6xl mx-auto"><div class="grid grid-cols-1 md:grid-cols-3 gap-8" id="fleetq-posts-grid"><div class="animate-pulse"><div class="bg-gray-200 h-48 rounded-xl mb-4"></div><div class="h-4 bg-gray-200 rounded mb-2"></div><div class="h-4 bg-gray-200 rounded w-2/3"></div></div><div class="animate-pulse"><div class="bg-gray-200 h-48 rounded-xl mb-4"></div><div class="h-4 bg-gray-200 rounded mb-2"></div><div class="h-4 bg-gray-200 rounded w-2/3"></div></div><div class="animate-pulse"><div class="bg-gray-200 h-48 rounded-xl mb-4"></div><div class="h-4 bg-gray-200 rounded mb-2"></div><div class="h-4 bg-gray-200 rounded w-2/3"></div></div></div></div></section>',
            ],
            'fleetq-blog-post-card' => [
                'label' => 'Post Card (Static)',
                'category' => 'Blog',
                'content' => '<article class="bg-white rounded-xl overflow-hidden shadow-sm border border-gray-200 hover:shadow-md transition-shadow"><img src="https://placehold.co/600x300" alt="Post thumbnail" class="w-full h-48 object-cover"/><div class="p-6"><span class="text-blue-600 text-xs font-semibold uppercase tracking-wider">Category</span><h3 class="text-xl font-bold text-gray-900 mt-1 mb-2"><a href="#" class="hover:text-blue-600">Your Blog Post Title Here</a></h3><p class="text-gray-600 text-sm mb-4">A brief excerpt from the blog post that gives readers a preview of what to expect...</p><div class="flex items-center gap-3 text-xs text-gray-500"><span>Jan 1, 2024</span><span>·</span><span>5 min read</span></div></div></article>',
            ],
        ];
    }

    public function getEditorScripts(): array
    {
        return [];
    }

    public function getEditorStyles(): array
    {
        return [];
    }
}
