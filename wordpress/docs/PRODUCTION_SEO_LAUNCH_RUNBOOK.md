# Production SEO Launch Runbook

## What Is Automated Locally

- `make monitor` checks `grokai.bot` as a topic radar.
- `make autopublish-news` creates original WordPress news posts from detected
  topics.
- `make news-cycle` runs both steps.
- `make seed` creates the baseline localized SEO surface.

The automation does not copy competitor article text. It uses discovered URLs as
topic signals and creates independent explanatory drafts.

## Cron

Example production cron from the `wordpress/` directory:

```cron
17 */6 * * * cd /path/to/GrokAi/wordpress && /usr/bin/make news-cycle >> /var/log/grokai-news-cycle.log 2>&1
```

Run every 6 hours at first. If quality review is required, change
`post_status` in `scripts/autopublish-news.php` from `publish` to `draft`.

## Google Search Console

Manual external steps:

1. Deploy the site on the final HTTPS domain.
2. Set WordPress `siteurl` and `home` to the production domain.
3. Open Google Search Console.
4. Add the domain property.
5. Verify DNS ownership.
6. Submit:

```text
https://<domain>/sitemap_index.xml
```

7. Inspect the homepage and a few important URLs.
8. Request indexing for the homepage and priority pages.

## Backlinks

Backlinks cannot be created from this local project. Required external work:

- submit useful pages to owned Telegram/social channels;
- add links from AllAI-owned properties;
- publish comparison/help posts that naturally link to the GrokAi guide;
- add footer/resource links from relevant internal sites;
- avoid spam link farms.

## Production Deploy Checklist

- Final domain selected.
- HTTPS enabled.
- WordPress `home` / `siteurl` set to the domain.
- `robots.txt` points to the production sitemap.
- Rank Math configured as the production sitemap/meta owner.
- Local fallback SEO plugin checked for duplicate meta with Rank Math.
- Search Console verified.
- Sitemap submitted.
- Cron enabled.
- First news-cycle log checked.
- Analytics / GTM connected.

