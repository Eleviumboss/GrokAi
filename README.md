# GrokAi WordPress SEO Project

Canonical implementation: `wordpress/`.

This project intentionally copies the working pattern of `grokai.bot` at the system level:

- WordPress CMS
- Rank Math SEO setup path
- Polylang localization path
- sitemap / robots / schema / canonical / lastmod workflow
- categories for `blog`, `news`, and `models`
- seeded localized SEO pages for 11 locales
- real WordPress posts for `blog`, `news`, and `models` so `post-sitemap.xml` is populated
- fresh-news monitor for `grokai.bot`
- CTA funnel to `https://allai.market/en/landing` with UTM tracking
- independent-site wording; the project does not claim to be official Grok/xAI

## Local Run

```bash
cd /Users/alexey/Documents/dev/GrokAi/wordpress
make pull
make up
make setup
make seed
```

Open:

```text
http://localhost:8088
```

Admin:

```text
http://localhost:8088/wp-admin
admin / admin
```

## Monitor competitor topics

```bash
cd /Users/alexey/Documents/dev/GrokAi/wordpress
make monitor
```

## Autopublish news topics

```bash
cd /Users/alexey/Documents/dev/GrokAi/wordpress
make news-cycle
```

This checks `grokai.bot` as a topic radar and publishes original WordPress news
posts for detected `/news/` topics. It does not copy competitor article text.

See `wordpress/docs/WORDPRESS_SEO_SYSTEM.md`.
See `wordpress/docs/PRODUCTION_SEO_LAUNCH_RUNBOOK.md` before production deploy,
Search Console setup, cron, or backlink work.
