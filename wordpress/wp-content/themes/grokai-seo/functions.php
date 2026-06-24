<?php

if (!defined('ABSPATH')) {
    exit;
}

define('GROKAI_VERSION', '0.1.4');
define('GROKAI_ALLAI_URL', 'https://allai.market/en/landing');

function grokai_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    remove_action('wp_head', 'rel_canonical');
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');

    register_nav_menus([
        'primary' => __('Primary Menu', 'grokai-seo'),
        'footer' => __('Footer Menu', 'grokai-seo'),
    ]);
}
add_action('after_setup_theme', 'grokai_setup');

function grokai_assets(): void
{
    wp_enqueue_style('grokai-style', get_stylesheet_uri(), [], GROKAI_VERSION);
}
add_action('wp_enqueue_scripts', 'grokai_assets');

function grokai_cta_url(string $content = 'site'): string
{
    $locale = grokai_current_locale();
    return add_query_arg([
        'utm_source' => 'grokai_seo_site',
        'utm_medium' => 'seo',
        'utm_campaign' => 'grok_ai',
        'utm_content' => sanitize_key($content),
        'utm_term' => sanitize_key($locale),
    ], GROKAI_ALLAI_URL);
}

function grokai_locales(): array
{
    return [
        'en' => ['label' => 'English', 'hreflang' => 'en', 'dir' => 'ltr'],
        'ru' => ['label' => 'Русский', 'hreflang' => 'ru', 'dir' => 'ltr'],
        'kk' => ['label' => 'Қазақша', 'hreflang' => 'kk', 'dir' => 'ltr'],
        'pt-br' => ['label' => 'Português BR', 'hreflang' => 'pt-BR', 'dir' => 'ltr'],
        'ar' => ['label' => 'العربية', 'hreflang' => 'ar', 'dir' => 'rtl'],
        'es' => ['label' => 'Español', 'hreflang' => 'es', 'dir' => 'ltr'],
        'de' => ['label' => 'Deutsch', 'hreflang' => 'de', 'dir' => 'ltr'],
        'fr' => ['label' => 'Français', 'hreflang' => 'fr', 'dir' => 'ltr'],
        'tr' => ['label' => 'Türkçe', 'hreflang' => 'tr', 'dir' => 'ltr'],
        'id' => ['label' => 'Bahasa Indonesia', 'hreflang' => 'id', 'dir' => 'ltr'],
        'hi' => ['label' => 'हिन्दी', 'hreflang' => 'hi', 'dir' => 'ltr'],
    ];
}

function grokai_current_locale(): string
{
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $first = explode('/', $path)[0] ?? 'en';
    return array_key_exists($first, grokai_locales()) ? $first : 'en';
}

function grokai_locale_dir(): string
{
    $locale = grokai_current_locale();
    return grokai_locales()[$locale]['dir'] ?? 'ltr';
}

function grokai_html_lang(): string
{
    $locale = grokai_current_locale();
    return grokai_locales()[$locale]['hreflang'] ?? 'en';
}

function grokai_alternate_links(): void
{
    if (is_admin()) {
        return;
    }

    $locales = grokai_locales();
    $currentLocale = grokai_current_locale();
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $parts = $path === '' ? [] : explode('/', $path);

    if ($parts && array_key_exists($parts[0], $locales)) {
        array_shift($parts);
    }

    $tail = implode('/', $parts);
    foreach ($locales as $code => $meta) {
        $href = home_url('/' . $code . '/' . ($tail ? $tail . '/' : ''));
        echo '<link rel="alternate" hreflang="' . esc_attr($meta['hreflang']) . '" href="' . esc_url($href) . '">' . "\n";
    }
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(home_url('/en/' . ($tail ? $tail . '/' : ''))) . '">' . "\n";
    echo '<meta property="og:locale" content="' . esc_attr(str_replace('-', '_', $locales[$currentLocale]['hreflang'])) . '">' . "\n";
}
add_action('wp_head', 'grokai_alternate_links', 2);

function grokai_schema(): void
{
    if (is_admin()) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => home_url('/#organization'),
                'name' => 'AllAI Market',
                'url' => home_url('/'),
            ],
            [
                '@type' => 'WebSite',
                '@id' => home_url('/#website'),
                'url' => home_url('/'),
                'name' => 'GrokAi Guide',
                'alternateName' => 'Independent Grok AI Guide',
                'publisher' => ['@id' => home_url('/#organization')],
                'inLanguage' => grokai_current_locale(),
            ],
        ],
    ];

    if (is_singular()) {
        $schema['@graph'][] = [
            '@type' => 'Article',
            '@id' => get_permalink() . '#richSnippet',
            'headline' => get_the_title(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'mainEntityOfPage' => get_permalink(),
            'publisher' => ['@id' => home_url('/#organization')],
        ];
    }

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'grokai_schema', 20);

function grokai_document_title_parts(array $title): array
{
    if (is_front_page()) {
        $title['title'] = 'Grok AI Free Chat Online';
    }
    $title['site'] = 'Grok AI';
    return $title;
}
add_filter('document_title_parts', 'grokai_document_title_parts');

function grokai_excerpt_text(int $words = 28): string
{
    if (has_excerpt()) {
        return get_the_excerpt();
    }
    return wp_trim_words(wp_strip_all_tags(get_the_content()), $words);
}

function grokai_visual_image(): string
{
    $slug = get_post_field('post_name', get_the_ID());
    $uri = get_page_uri(get_the_ID());

    $image = 'automation-insights.jpg';
    if (str_contains($uri, 'features') || str_contains($uri, 'solutions')) {
        $image = 'ai-dashboard.jpg';
    } elseif (str_contains($uri, 'how-to-use') || str_contains($uri, 'api')) {
        $image = 'product-team.jpg';
    } elseif (str_contains($uri, 'blog') || str_contains($slug, 'grok-vs') || str_contains($slug, 'what-is')) {
        $image = 'research-writing.jpg';
    } elseif (str_contains($uri, 'news') || str_contains($slug, 'grok-4') || str_contains($slug, 'grokpedia')) {
        $image = 'news-workflow.jpg';
    } elseif (str_contains($uri, 'models') || str_contains($slug, 'grok-3') || str_contains($slug, 'image')) {
        $image = 'office-workspace.jpg';
    } elseif (str_contains($uri, 'faq') || str_contains($uri, 'download')) {
        $image = 'team-workflow.jpg';
    }

    return get_template_directory_uri() . '/assets/images/' . $image;
}

function grokai_page_label(): string
{
    if (is_single()) {
        $category = get_the_category();
        return $category ? ucfirst($category[0]->slug) : 'Guide';
    }

    $uri = get_page_uri(get_the_ID());
    if (str_contains($uri, 'news')) {
        return 'News';
    }
    if (str_contains($uri, 'blog')) {
        return 'Guide';
    }
    if (str_contains($uri, 'models')) {
        return 'Model';
    }
    return get_post_meta(get_the_ID(), '_grokai_eyebrow', true) ?: 'Guide';
}
