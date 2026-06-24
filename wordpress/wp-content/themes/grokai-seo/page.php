<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$assetBase = get_template_directory_uri() . '/assets/images/';
?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <section class="inner-hero">
            <div class="container inner-hero-grid">
                <div class="inner-hero-copy">
                    <span class="hash-label compact"># <?php echo esc_html(grokai_page_label()); ?></span>
                    <h1><?php the_title(); ?></h1>
                    <p class="inner-lead"><?php echo esc_html(grokai_excerpt_text(42)); ?></p>
                    <div class="mini-proof-row">
                        <span>Free access</span>
                        <span>No sign-up</span>
                        <span>Upload files</span>
                    </div>
                    <div class="actions">
                        <a class="btn pulse" href="<?php echo esc_url(grokai_cta_url(get_post_field('post_name') . '_primary')); ?>">Start Free</a>
                        <a class="btn secondary" href="#content">Read More</a>
                    </div>
                </div>
                <div class="inner-visual-wrap">
                    <img class="inner-visual" src="<?php echo esc_url(grokai_visual_image()); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="eager">
                    <div class="floating-note note-a">Summarize docs</div>
                    <div class="floating-note note-b">Compare models</div>
                    <div class="floating-note note-c">Create in AllAI</div>
                </div>
            </div>
        </section>

        <section class="inner-benefits">
            <div class="container benefit-grid">
                <article class="benefit-card">
                    <img src="<?php echo esc_url($assetBase . 'research-writing.jpg'); ?>" alt="AI document and writing workflow" loading="lazy">
                    <span class="mini-icon">01</span>
                    <h3>Start Chat</h3>
                    <p>Open the AI chat immediately and begin with the exact question that brought you here.</p>
                </article>
                <article class="benefit-card">
                    <img src="<?php echo esc_url($assetBase . 'ai-dashboard.jpg'); ?>" alt="AI dashboard workflow" loading="lazy">
                    <span class="mini-icon">02</span>
                    <h3>Upload Files</h3>
                    <p>Use PDFs, docs, notes, and links to get summaries, explanations, and fast takeaways.</p>
                </article>
                <article class="benefit-card">
                    <img src="<?php echo esc_url($assetBase . 'product-team.jpg'); ?>" alt="AI content creation workflow" loading="lazy">
                    <span class="mini-icon">03</span>
                    <h3>Get Instant Answers</h3>
                    <p>Move from research into a real output without setup, account creation, or friction.</p>
                </article>
            </div>
        </section>

        <section class="page-showcase">
            <div class="container page-showcase-grid">
                <div>
                    <span class="hash-label compact"># Practical use</span>
                    <h2>Turn this topic into a free AI workflow right away.</h2>
                    <p>The strongest internal page promise is simple: understand the topic, try it free, and keep going with files, chat, and faster answers.</p>
                </div>
                <div class="mini-gallery">
                    <img src="<?php echo esc_url($assetBase . 'office-workspace.jpg'); ?>" alt="AI workspace on laptop" loading="lazy">
                    <img src="<?php echo esc_url($assetBase . 'news-workflow.jpg'); ?>" alt="AI research workflow" loading="lazy">
                </div>
            </div>
        </section>

        <section id="content" class="content-section">
            <div class="container content-grid">
                <article class="article-panel">
                    <?php the_content(); ?>
                </article>
                <aside class="side-panel">
                    <span class="side-kicker">Ready to start free?</span>
                    <h3>Use Grok-style AI in AllAI</h3>
                    <p>No account barrier, fast chat, file uploads, and a direct path from this guide into a practical AI workflow.</p>
                    <div class="side-checks">
                        <span>Free chat</span>
                        <span>File upload</span>
                        <span>Private feel</span>
                        <span>Fast answers</span>
                    </div>
                    <a class="btn" href="<?php echo esc_url(grokai_cta_url(get_post_field('post_name') . '_side_cta')); ?>">Try Now</a>
                </aside>
            </div>
        </section>

        <section class="prompt-section">
            <div class="container prompt-panel">
                <div>
                    <span class="hash-label compact"># Try this prompt</span>
                    <h2>Paste this prompt and get an answer instantly.</h2>
                </div>
                <div class="prompt-card">
                    <p>“Explain <?php echo esc_html(wp_trim_words(get_the_title(), 9, '')); ?> in simple language, then give me 5 practical ways to use it today.”</p>
                    <a class="text-cta" href="<?php echo esc_url(grokai_cta_url(get_post_field('post_name') . '_prompt_cta')); ?>">Try this for free →</a>
                </div>
            </div>
        </section>

        <section class="inner-cta">
            <div class="container cta-panel">
                <div>
                    <span class="hash-label compact"># Next step</span>
                    <h2>Do not stop at reading. Start free chat now.</h2>
                    <p>This is an independent Grok AI guide. The practical next step is a free Grok-style AI workflow with chat, files, and instant answers inside AllAI.</p>
                </div>
                <a class="btn pulse" href="<?php echo esc_url(grokai_cta_url(get_post_field('post_name') . '_final_cta')); ?>">Start Free</a>
            </div>
        </section>
        <a class="sticky-cta" href="<?php echo esc_url(grokai_cta_url(get_post_field('post_name') . '_sticky')); ?>">Start Free Chat</a>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
