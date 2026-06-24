<?php
if (!defined('ABSPATH')) {
    exit;
}
$locale = grokai_current_locale();
$dir = grokai_locale_dir();
$lang = grokai_html_lang();
?><!doctype html>
<html lang="<?php echo esc_attr($lang); ?>" dir="<?php echo esc_attr($dir); ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?php echo esc_url(home_url('/' . $locale . '/')); ?>">
            <span class="logo-mark">/</span>
            <span>Grok AI</span>
        </a>
        <nav class="nav" aria-label="<?php esc_attr_e('Primary navigation', 'grokai-seo'); ?>">
            <a href="<?php echo esc_url(home_url('/' . $locale . '/about/')); ?>">About</a>
            <a href="<?php echo esc_url(home_url('/' . $locale . '/solutions/')); ?>">Solutions</a>
            <a href="<?php echo esc_url(home_url('/' . $locale . '/features/')); ?>">Features</a>
            <a href="<?php echo esc_url(home_url('/' . $locale . '/how-to-use/')); ?>">How to Use</a>
            <a href="<?php echo esc_url(home_url('/' . $locale . '/faq/')); ?>">Faq</a>
            <a href="<?php echo esc_url(home_url('/' . $locale . '/blog/what-is-grok/')); ?>">Blog</a>
            <a href="<?php echo esc_url(home_url('/' . $locale . '/news/grok-4-arrives/')); ?>">News</a>
            <a href="<?php echo esc_url(grokai_cta_url('nav_contacts')); ?>">Contacts</a>
        </nav>
        <div class="header-actions">
            <a class="download-link" href="<?php echo esc_url(home_url('/' . $locale . '/download/')); ?>">Download</a>
            <a class="btn compact" href="<?php echo esc_url(grokai_cta_url('header_try_now')); ?>">Start Free</a>
        </div>
    </div>
</header>
