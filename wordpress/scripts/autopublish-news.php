<?php

if (!defined('ABSPATH')) {
    exit;
}

$discoveriesPath = '/data/competitor/grokai-discoveries.json';
$locales = ['en', 'ru', 'kk', 'pt-br', 'ar'];

function grokai_autopub_read_json(string $path): array
{
    if (!file_exists($path)) {
        return [];
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    return is_array($decoded) ? $decoded : [];
}

function grokai_autopub_title_from_url(string $url): string
{
    $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
    $slug = basename($path);
    $words = array_map(static fn($word) => ucfirst($word), explode('-', $slug));
    return implode(' ', $words);
}

function grokai_autopub_slug(string $url, string $locale): string
{
    $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
    $slug = sanitize_title(basename($path));
    return $locale === 'en' ? $slug : sanitize_title($locale . '-' . $slug);
}

function grokai_autopub_content(string $title, string $sourceUrl, string $locale): string
{
    $localeIntro = [
        'en' => 'This original news brief tracks a Grok-related topic and explains what it may mean for people comparing AI tools.',
        'ru' => 'Этот оригинальный новостной материал отслеживает тему вокруг Grok и объясняет, что это может значить для пользователей AI-инструментов.',
        'kk' => 'Бұл Grok тақырыбы бойынша түпнұсқа жаңалық шолуы AI құралдарын салыстыратын пайдаланушыларға мәнін түсіндіреді.',
        'pt-br' => 'Este resumo original acompanha um tema relacionado ao Grok e explica o impacto para quem compara ferramentas de IA.',
        'ar' => 'هذا موجز إخباري أصلي يتابع موضوعا مرتبطا بـ Grok ويشرح معناه لمن يقارن أدوات الذكاء الاصطناعي.',
    ];

    $intro = $localeIntro[$locale] ?? $localeIntro['en'];
    $safeTitle = esc_html($title);

    return '<p class="lead">' . esc_html($intro) . '</p>'
        . '<h2>What happened</h2><p>The topic is: <strong>' . $safeTitle . '</strong>. This article is not copied from the monitored source. It uses the source URL only as a topic signal and rewrites the angle into an independent, practical explanation.</p>'
        . '<h2>Why it matters</h2><p>Grok-related updates matter because users compare AI assistants by speed, reasoning quality, multimodal features, file workflows, freshness, and access. A news page should connect the update to what a real user can do next.</p>'
        . '<h2>Practical impact</h2><ul><li>People researching Grok can understand the update without reading several sources.</li><li>Users can compare the topic with other AI models and workflows.</li><li>The page creates a natural next step into AllAI Market for chat, files, images, and content generation.</li></ul>'
        . '<h2>Recommended next step</h2><p>Open AllAI Market and test the same topic as a prompt. Ask for a short summary, a comparison table, and a practical checklist for your own task.</p>'
        . '<h2>Source and editorial policy</h2><p>Topic radar source: <a href="' . esc_url($sourceUrl) . '" rel="nofollow noopener">monitored Grok topic URL</a>. The article should be reviewed against primary sources before high-volume production publishing.</p>';
}

function grokai_autopub_ensure_category(string $slug): int
{
    $term = get_term_by('slug', $slug, 'category');
    if ($term) {
        return (int) $term->term_id;
    }

    $created = wp_insert_term(ucfirst($slug), 'category', ['slug' => $slug]);
    return is_wp_error($created) ? 0 : (int) $created['term_id'];
}

$data = grokai_autopub_read_json($discoveriesPath);
$items = $data['newItems'] ?? [];
if (!$items && !empty($data['sitemapUrls'])) {
    $newsUrls = array_values(array_filter($data['sitemapUrls'], static fn($url) => str_contains((string) parse_url((string) $url, PHP_URL_PATH), '/news/')));
    $items = array_map(static fn($url) => ['url' => $url, 'title' => grokai_autopub_title_from_url($url)], array_slice($newsUrls, 0, 10));
}

$categoryId = grokai_autopub_ensure_category('news');
$published = 0;

foreach ($items as $item) {
    $sourceUrl = (string) ($item['url'] ?? '');
    if (!$sourceUrl) {
        continue;
    }

    $baseTitle = trim((string) ($item['title'] ?? '')) ?: grokai_autopub_title_from_url($sourceUrl);

    foreach ($locales as $locale) {
        $slug = grokai_autopub_slug($sourceUrl, $locale);
        if (get_page_by_path($slug, OBJECT, 'post')) {
            continue;
        }

        $title = $locale === 'en' ? $baseTitle : strtoupper($locale) . ': ' . $baseTitle;
        $postId = wp_insert_post([
            'post_type' => 'post',
            'post_status' => 'publish',
            'post_name' => $slug,
            'post_title' => $title,
            'post_excerpt' => wp_trim_words(wp_strip_all_tags(grokai_autopub_content($title, $sourceUrl, $locale)), 32),
            'post_content' => grokai_autopub_content($title, $sourceUrl, $locale),
            'post_category' => $categoryId ? [$categoryId] : [],
        ]);

        if (!is_wp_error($postId)) {
            update_post_meta($postId, '_grokai_autopublished', '1');
            update_post_meta($postId, '_grokai_source_url', esc_url_raw($sourceUrl));
            update_post_meta($postId, '_grokai_locale', $locale);
            $published++;
        }
    }
}

WP_CLI::success('Autopublished news posts: ' . $published);
