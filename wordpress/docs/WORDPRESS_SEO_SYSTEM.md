# GrokAi WordPress SEO System

This is the canonical implementation because `grokai.bot` is WordPress-based.

## Why WordPress

- admin UI for fast news publishing
- Rank Math / Yoast style sitemap and schema workflow
- automatic `lastmod` on posts and pages
- simple categories: `blog`, `news`, `models`
- easy handoff to content operators

## Seeded Surface

`make seed` creates:

- 220 published SEO pages: 11 locales x 20 page nodes
- 9 published WordPress posts for the canonical English `blog`, `news`, and
  `models` clusters
- production-style structured page content with practical sections, FAQ,
  comparisons, workflow recommendations, and independent-site disclaimers
- localized titles and meta descriptions for the priority `ru`, `kk`, `pt-BR`,
  and `ar` surfaces
- Arabic RTL output through `dir="rtl"`
- an independent-site disclaimer so the project does not claim to be official
  Grok, xAI, or X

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

## Competitor Monitor

```bash
cd /Users/alexey/Documents/dev/GrokAi/wordpress
make monitor
```

The monitor watches:

- `https://grokai.bot/wp-json/wp/v2/posts?...`
- `https://grokai.bot/post-sitemap.xml`

It writes discoveries to:

- `data/competitor/grokai-discoveries.json`

## News Autopublishing

```bash
make news-cycle
```

This runs the monitor and then `scripts/autopublish-news.php`.

The autopublisher:

- only accepts monitored `/news/` URLs as topic radar input
- creates original WordPress posts instead of copying competitor text
- publishes English plus `ru`, `kk`, `pt-br`, and `ar` localized variants
- stores `_grokai_autopublished=1`
- stores `_grokai_source_url`
- assigns the `news` category so `/post-sitemap.xml` is updated

For editorial review, change `post_status` in
`scripts/autopublish-news.php` from `publish` to `draft`.

## Production SEO Plugins

The setup target installs:

- Rank Math SEO
- Polylang

Rank Math is closest to `grokai.bot`. Polylang is the WordPress-native
localization layer for the requested `en`, `ru`, `kk`, `pt-BR`, `ar`, `es`,
`de`, `fr`, `tr`, `id`, and `hi` surfaces.

Keep the theme's MU plugin active as a lightweight fallback, but avoid duplicate
meta descriptions/canonicals if Rank Math is active.

The fallback MU plugin serves Rank Math-style XML endpoints locally:

- `/sitemap_index.xml`
- `/post-sitemap.xml`
- `/page-sitemap.xml`
- `/category-sitemap.xml`
- `/local-sitemap.xml`

In production, fully configure Rank Math and keep only one sitemap/meta owner.

## Funnel

All CTA links route to:

```text
https://allai.market/en/landing
```

with UTM:

```text
utm_source=grokai_seo_site
utm_medium=seo
utm_campaign=grok_ai
utm_content=<placement>
utm_term=<locale>
```
