<?php
/**
 * Plugin Name: GrokAi SEO Basics
 * Description: Lightweight SEO defaults matching the grokai.bot pattern when Rank Math is not installed locally.
 */

if (!defined('ABSPATH')) {
    exit;
}

function grokai_meta_description(): void
{
    if (is_admin()) {
        return;
    }

    if (is_singular()) {
        $description = has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_post_field('post_content', get_the_ID())), 26);
    } else {
        $description = 'Grok AI free chat, model guides, comparisons, API notes, and news routed into AllAI Market.';
    }

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<link rel="canonical" href="' . esc_url(is_singular() ? get_permalink() : home_url($_SERVER['REQUEST_URI'] ?? '/')) . '">' . "\n";
}
add_action('wp_head', 'grokai_meta_description', 1);

function grokai_rankmath_style_sitemap(): void
{
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $allowed = ['sitemap_index.xml', 'page-sitemap.xml', 'post-sitemap.xml', 'category-sitemap.xml', 'local-sitemap.xml'];

    if (!in_array($path, $allowed, true)) {
        return;
    }

    status_header(200);
    header('Content-Type: application/xml; charset=UTF-8');

    if ($path === 'sitemap_index.xml') {
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (['post-sitemap.xml', 'page-sitemap.xml', 'category-sitemap.xml', 'local-sitemap.xml'] as $sitemap) {
            echo "\t<sitemap><loc>" . esc_url(home_url('/' . $sitemap)) . '</loc><lastmod>' . esc_html(gmdate('c')) . '</lastmod></sitemap>' . "\n";
        }
        echo '</sitemapindex>';
        exit;
    }

    if ($path === 'category-sitemap.xml') {
        $terms = get_terms(['taxonomy' => 'category', 'hide_empty' => false]);
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($terms as $term) {
            echo "\t<url><loc>" . esc_url(get_term_link($term)) . '</loc><lastmod>' . esc_html(gmdate('c')) . '</lastmod></url>' . "\n";
        }
        echo '</urlset>';
        exit;
    }

    if ($path === 'local-sitemap.xml') {
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>' . esc_url(home_url('/locations.kml')) . '</loc><lastmod>' . esc_html(gmdate('c')) . '</lastmod></url></urlset>';
        exit;
    }

    $postType = $path === 'page-sitemap.xml' ? 'page' : 'post';
    $items = get_posts([
        'post_type' => $postType,
        'post_status' => 'publish',
        'numberposts' => 1000,
        'orderby' => 'modified',
        'order' => 'DESC',
    ]);

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($items as $item) {
        echo "\t<url><loc>" . esc_url(get_permalink($item)) . '</loc><lastmod>' . esc_html(get_post_modified_time('c', true, $item)) . '</lastmod></url>' . "\n";
    }
    echo '</urlset>';
    exit;
}
add_action('template_redirect', 'grokai_rankmath_style_sitemap', 0);

function grokai_robots_sitemap(string $output, bool $public): string
{
    $output = preg_replace('/Sitemap:\s*.*wp-sitemap\.xml\s*/', '', $output) ?? $output;
    return rtrim($output) . "\n\nSitemap: " . home_url('/sitemap_index.xml') . "\n";
}
add_filter('robots_txt', 'grokai_robots_sitemap', 10, 2);
