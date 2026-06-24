<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="container article">
    <span class="eyebrow"><?php single_cat_title('', true); ?></span>
    <h1><?php echo esc_html(get_the_archive_title() ?: 'Grok AI'); ?></h1>
    <div class="grid">
        <?php while (have_posts()) : the_post(); ?>
            <a class="card" href="<?php the_permalink(); ?>">
                <h3><?php the_title(); ?></h3>
                <p><?php echo esc_html(grokai_excerpt_text()); ?></p>
            </a>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
