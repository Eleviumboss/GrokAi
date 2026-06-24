<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$locale = grokai_current_locale();
$assetBase = get_template_directory_uri() . '/assets/images/';
?>
<main>
    <section class="hero-dark">
        <div class="container hero">
            <div class="hero-copy-block">
                <div class="hero-pill-row">
                    <span>Free access</span>
                    <span>No sign-up</span>
                    <span>Upload files</span>
                    <span>Private chats</span>
                </div>
                <h1>Think smarter.<br>Work faster.<br>Grok AI.</h1>
                <p class="hero-copy">Use Grok-style AI chat free. Upload documents, ask questions, summarize links, and get instant answers with no setup, no account, and no barriers.</p>
                <div class="actions">
                    <a class="btn pulse" href="<?php echo esc_url(grokai_cta_url('home_start_free')); ?>">Start Free</a>
                    <a class="btn secondary dark" href="<?php echo esc_url(grokai_cta_url('home_try_to_use')); ?>">Try to Use</a>
                </div>
                <div class="trust-row">
                    <span>No account required</span>
                    <span>PDF, DOCX, TXT</span>
                    <span>Instant responses</span>
                </div>
            </div>
            <div class="prompt-stage" aria-label="Example AI prompts">
                <div class="glow-orbit"></div>
                <div class="prompt-bubble bubble-one">Give me a surprising historical fact I can share at dinner</div>
                <div class="prompt-bubble bubble-two">Write a message inviting coworkers to a weekend picnic</div>
                <div class="prompt-bubble bubble-three">Generate a simple script that organizes my to-do list by priority</div>
                <div class="prompt-bubble bubble-four">Build a short bio page for me after asking about my hobbies</div>
                <div class="prompt-bubble bubble-five">Quiz me on basic coding concepts to sharpen my skills</div>
            </div>
        </div>
    </section>

    <section class="quick-start-section">
        <div class="container section-heading-row">
            <div>
                <span class="hash-label compact"># Start with a real task</span>
                <h2>Start chatting, uploading, and getting answers instantly.</h2>
            </div>
            <p>People click when the next step is obvious: upload a file, ask a question, summarize a page, or start free chat immediately.</p>
        </div>
        <div class="container visual-action-grid">
            <a href="<?php echo esc_url(grokai_cta_url('strip_documents')); ?>" class="visual-action-card">
                <img src="<?php echo esc_url($assetBase . 'research-writing.jpg'); ?>" alt="Document summary workflow" loading="lazy">
                <span>Documents</span>
                <strong>Summarize a document</strong>
                <p>Upload, ask, extract key points, and continue working.</p>
            </a>
            <a href="<?php echo esc_url(grokai_cta_url('strip_images')); ?>" class="visual-action-card">
                <img src="<?php echo esc_url($assetBase . 'ai-dashboard.jpg'); ?>" alt="AI image and creative workflow" loading="lazy">
                <span>Creative</span>
                <strong>Create images</strong>
                <p>Turn a text idea into a campaign visual or concept.</p>
            </a>
            <a href="<?php echo esc_url(grokai_cta_url('strip_writing')); ?>" class="visual-action-card">
                <img src="<?php echo esc_url($assetBase . 'office-workspace.jpg'); ?>" alt="Writing with AI on laptop" loading="lazy">
                <span>Writing</span>
                <strong>Write faster</strong>
                <p>Draft emails, posts, scripts, captions, and replies.</p>
            </a>
            <a href="<?php echo esc_url(grokai_cta_url('strip_research')); ?>" class="visual-action-card featured">
                <img src="<?php echo esc_url($assetBase . 'product-team.jpg'); ?>" alt="Team using AI tools together" loading="lazy">
                <span>Workspace</span>
                <strong>Start Free Chat</strong>
                <p>Open the AI workspace and begin with no sign-up barrier.</p>
            </a>
        </div>
    </section>

    <section class="image-copy-section">
        <div class="container split">
            <img class="feature-photo" src="<?php echo esc_url($assetBase . 'office-workspace.jpg'); ?>" alt="Person using AI tools on a laptop" loading="lazy">
            <div class="section-copy">
                <span class="hash-label compact"># Instant output</span>
                <h2>Use AI like a fast, private assistant.</h2>
                <p>Upload a PDF, paste a link, ask for a summary, or request a draft. The strongest offer is simple: you get useful AI output right away instead of another long signup flow.</p>
                <p>This is why “free”, “no account”, and “instant answers” convert so well for Grok-style search traffic.</p>
                <a class="text-cta" href="<?php echo esc_url(grokai_cta_url('image_section_cta')); ?>">Start free and ask your first question →</a>
            </div>
        </div>
    </section>

    <section class="privacy-band">
        <div class="container privacy-grid">
            <article class="privacy-card">
                <strong>No Account Required</strong>
                <p>Open the site and start chatting without registration friction.</p>
            </article>
            <article class="privacy-card">
                <strong>Secure File Handling</strong>
                <p>Upload documents, ask questions, and turn long files into quick summaries.</p>
            </article>
            <article class="privacy-card">
                <strong>Private by Default</strong>
                <p>The page should feel safe, direct, and useful from the first click.</p>
            </article>
            <article class="privacy-card">
                <strong>Free to Try</strong>
                <p>Cold search traffic converts better when the first action costs nothing.</p>
            </article>
        </div>
    </section>

    <section class="showcase-section">
        <div class="container showcase-grid">
            <div class="showcase-copy">
                <span class="hash-label compact"># Built for intent</span>
                <h2>Visitors already know what they want: free chat, file summaries, and instant help.</h2>
                <p>Cold SEO traffic is impatient. The winning page tells them they can start immediately, upload files, and get practical answers with no technical barrier.</p>
                <a class="text-cta" href="<?php echo esc_url(grokai_cta_url('showcase_cta')); ?>">Open free AI chat →</a>
            </div>
            <div class="showcase-mosaic">
                <img class="mosaic-large" src="<?php echo esc_url($assetBase . 'automation-insights.jpg'); ?>" alt="AI automation and insights workflow" loading="lazy">
                <img src="<?php echo esc_url($assetBase . 'news-workflow.jpg'); ?>" alt="AI news and research workflow" loading="lazy">
                <img src="<?php echo esc_url($assetBase . 'team-workflow.jpg'); ?>" alt="Team workflow with AI" loading="lazy">
            </div>
        </div>
    </section>

    <section class="outcome-section">
        <div class="container outcome-layout">
            <div>
                <span class="hash-label compact"># Why people click</span>
                <h2>One page, one promise: free answers now.</h2>
            </div>
            <div class="outcome-list">
                <div class="outcome-item">
                    <span>01</span>
                    <strong>The search intent is transactional</strong>
                    <p>They want Grok free, AI chat free, summaries, comparisons, or quick answers right now.</p>
                </div>
                <div class="outcome-item">
                    <span>02</span>
                    <strong>The CTA is low friction</strong>
                    <p>Free, instant, no sign-up, and file upload are stronger than generic “learn more” wording.</p>
                </div>
                <div class="outcome-item">
                    <span>03</span>
                    <strong>The page still upgrades the user</strong>
                    <p>The first promise is free chat. The second step is a broader AI workspace inside AllAI.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="tools-section">
        <div class="container">
            <h2>Powerful Features to Boost Your Productivity</h2>
            <p class="section-lead">Explore the exact use cases people search for: document summaries, fast answers, voice input, link analysis, multilingual support, and instant data insights.</p>
            <div class="feature-grid">
                <article class="tool-card">
                    <span class="tool-icon">↻</span>
                    <h3>Real-Time Responses</h3>
                    <p>Get direct answers for quick facts, deeper research, and follow-up questions without delays.</p>
                </article>
                <article class="tool-card">
                    <span class="tool-icon">PDF</span>
                    <h3>Document Summarization</h3>
                    <p>Summarize long documents and extract the key points users need before they act.</p>
                </article>
                <article class="tool-card">
                    <span class="tool-icon">◎</span>
                    <h3>Voice Recognition</h3>
                    <p>Capture hands-free questions and route them into fast AI answers for mobile workflows.</p>
                </article>
                <article class="tool-card">
                    <span class="tool-icon">◉</span>
                    <h3>Content Interpretation</h3>
                    <p>Turn articles, reports, and links into clear takeaways that are easier to understand.</p>
                </article>
                <article class="tool-card">
                    <span class="tool-icon">DATA</span>
                    <h3>Data Insights</h3>
                    <p>Analyze uploaded data, find patterns, and explain results in plain language.</p>
                </article>
                <article class="tool-card">
                    <span class="tool-icon">A文</span>
                    <h3>Multilingual Support</h3>
                    <p>Answer search demand across English, Russian, Kazakh, Portuguese, Arabic, and more.</p>
                </article>
            </div>
            <div class="center-cta">
                <a class="btn" href="<?php echo esc_url(grokai_cta_url('features_center_cta')); ?>">Start Free Chatting Now</a>
            </div>
        </div>
    </section>

    <section class="workflow-section">
        <div class="container workflow-head">
            <div>
                <span class="hash-label"># Workflow</span>
                <h2>Unlock Smarter Workflows with Grok AI</h2>
                <p class="section-lead">From first question to finished answer, the path is simple: start chat, upload content, ask follow-ups, and move faster without creating an account first.</p>
            </div>
            <img class="workflow-photo" src="<?php echo esc_url($assetBase . 'team-workflow.jpg'); ?>" alt="Team using laptops for AI workflow planning" loading="lazy">
        </div>
        <div class="container workflow-grid">
            <article class="workflow-card">
                <h3>Speed Up Daily Tasks</h3>
                <p>Summarize docs, respond to questions, or extract key points without manual reading.</p>
            </article>
            <article class="workflow-card">
                <h3>Turn Links into Insights</h3>
                <p>Paste URLs from articles, blogs, or research and get quick, actionable takeaways.</p>
            </article>
            <article class="workflow-card">
                <h3>Collaborate Smarter</h3>
                <p>Use AI during meetings to analyze notes, generate talking points, and follow up.</p>
            </article>
            <article class="workflow-card">
                <h3>Make Better Decisions</h3>
                <p>Analyze reports, data, and feedback to get summaries and trends in plain English.</p>
            </article>
            <article class="workflow-card">
                <h3>Write with Confidence</h3>
                <p>Brainstorm ideas, refine drafts, and reword emails, posts, captions, or scripts.</p>
            </article>
            <article class="workflow-card">
                <h3>Stay Focused</h3>
                <p>Move from search intent into one clear next action: open AllAI and create.</p>
            </article>
        </div>
    </section>

    <section class="section white-band">
        <div class="container">
            <span class="hash-label"># SEO clusters</span>
            <h2>Model pages, comparisons, guides, and news.</h2>
            <div class="grid">
                <?php
                $featured = new WP_Query([
                    'post_type' => ['page', 'post'],
                    'posts_per_page' => 6,
                    'meta_key' => '_grokai_featured',
                    'meta_value' => '1',
                    'orderby' => 'modified',
                    'order' => 'DESC',
                ]);
                while ($featured->have_posts()) :
                    $featured->the_post();
                    ?>
                    <a class="card" href="<?php the_permalink(); ?>">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo esc_html(grokai_excerpt_text()); ?></p>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>

    <a class="sticky-cta" href="<?php echo esc_url(grokai_cta_url('sticky_mobile')); ?>">Start Free Chat</a>
</main>
<?php get_footer(); ?>
