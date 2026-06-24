import fs from "node:fs/promises";
import path from "node:path";

const root = process.cwd();
const statePath = path.join(root, "data/competitor/grokai-state.json");
const discoveriesPath = path.join(root, "data/competitor/grokai-discoveries.json");
const postsApi = "https://grokai.bot/wp-json/wp/v2/posts?per_page=100&_fields=link,date,modified,title,categories";
const sitemapUrl = "https://grokai.bot/post-sitemap.xml";

async function readJson(file, fallback) {
  try {
    return JSON.parse(await fs.readFile(file, "utf8"));
  } catch {
    return fallback;
  }
}

async function fetchJson(url) {
  const response = await fetch(url, { headers: { "user-agent": "GrokAiSEO/0.1" } });
  if (!response.ok) throw new Error(`Failed ${url}: ${response.status}`);
  return response.json();
}

async function fetchText(url) {
  const response = await fetch(url, { headers: { "user-agent": "GrokAiSEO/0.1" } });
  if (!response.ok) throw new Error(`Failed ${url}: ${response.status}`);
  return response.text();
}

function cleanTitle(title) {
  return String(title ?? "")
    .replace(/<[^>]*>/g, "")
    .replace(/&#8216;/g, "'")
    .replace(/&#8217;/g, "'")
    .replace(/&amp;/g, "&")
    .trim();
}

function extractSitemapUrls(xml) {
  return [...xml.matchAll(/<loc>(.*?)<\/loc>/g)].map((match) => match[1]);
}

const previous = await readJson(statePath, { seenUrls: [] });
const [posts, sitemapXml] = await Promise.all([fetchJson(postsApi), fetchText(sitemapUrl)]);
const sitemapUrls = extractSitemapUrls(sitemapXml);
const seen = new Set(previous.seenUrls);
const current = posts.map((post) => ({
  title: cleanTitle(post.title?.rendered),
  url: post.link,
  publishedAt: post.date,
  modifiedAt: post.modified,
  source: "grokai.bot",
  recommendedAction: "Use as topic radar only. Draft original article, verify with primary sources, localize, publish.",
}));
const newItems = current.filter((item) => item.url && !seen.has(item.url));

await fs.mkdir(path.dirname(statePath), { recursive: true });
await fs.writeFile(discoveriesPath, JSON.stringify({ checkedAt: new Date().toISOString(), newItems, sitemapUrls }, null, 2));
await fs.writeFile(statePath, JSON.stringify({ checkedAt: new Date().toISOString(), seenUrls: [...new Set([...previous.seenUrls, ...current.map((item) => item.url)])] }, null, 2));

console.log(`Checked grokai.bot. New posts: ${newItems.length}`);
for (const item of newItems) {
  console.log(`- ${item.title} ${item.url}`);
}
