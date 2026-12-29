#!/usr/bin/env node
/**
 * Read-only public SEO and page-structure audit for the Insightistic WordPress
 * website. Uses only Node's built-in fetch and does not require npm packages.
 *
 * Usage: node seo-live-audit.mjs https://www.insightistic.com/
 */

const root = new URL(process.argv[2] || "https://www.insightistic.com/");
const host = root.hostname.toLowerCase();
const timeoutMs = 18_000;
const maxSitemapUrls = 500;

function decode(value = "") {
  return value
    .replace(/&amp;/gi, "&").replace(/&quot;/gi, '"').replace(/&#39;|&apos;/gi, "'")
    .replace(/&lt;/gi, "<").replace(/&gt;/gi, ">")
    .replace(/&#(\d+);/g, (_, n) => String.fromCodePoint(Number(n)))
    .replace(/&#x([\da-f]+);/gi, (_, n) => String.fromCodePoint(parseInt(n, 16)));
}

function attribute(tag, key) {
  const match = tag.match(new RegExp(`\\b${key}\\s*=\\s*(?:"([^"]*)"|'([^']*)'|([^\\s>]+))`, "i"));
  return decode(match?.[1] ?? match?.[2] ?? match?.[3] ?? "");
}

function stripMarkup(value = "") {
  return decode(value.replace(/<script\b[\s\S]*?<\/script>/gi, " ").replace(/<style\b[\s\S]*?<\/style>/gi, " ").replace(/<[^>]+>/g, " "))
    .replace(/\s+/g, " ").trim();
}

async function request(url) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), timeoutMs);
  try {
    const response = await fetch(url, {
      redirect: "follow",
      signal: controller.signal,
      headers: { "User-Agent": "InsightisticPublicSEOAudit/1.0", Accept: "text/html,application/xml,text/plain,*/*" },
    });
    return response;
  } finally {
    clearTimeout(timer);
  }
}

const visitedSitemaps = new Set();
const pageUrls = new Set();
const sitemapResults = [];
const sitemapQueue = [new URL("/sitemap.xml", root).href];

while (sitemapQueue.length && pageUrls.size < maxSitemapUrls) {
  const sitemapUrl = sitemapQueue.shift();
  if (visitedSitemaps.has(sitemapUrl)) continue;
  visitedSitemaps.add(sitemapUrl);
  try {
    const response = await request(sitemapUrl);
    const body = await response.text();
    sitemapResults.push({ url: sitemapUrl, status: response.status, contentType: response.headers.get("content-type") || "" });
    for (const [, rawLoc] of body.matchAll(/<loc>\s*([^<]+?)\s*<\/loc>/gi)) {
      const loc = new URL(decode(rawLoc.trim()), sitemapUrl);
      if (!/^https?:$/.test(loc.protocol) || loc.hostname.toLowerCase() !== host) continue;
      if (/\.xml(?:$|\?)/i.test(loc.pathname)) sitemapQueue.push(loc.href);
      else pageUrls.add(loc.href);
      if (pageUrls.size >= maxSitemapUrls) break;
    }
  } catch (error) {
    sitemapResults.push({ url: sitemapUrl, error: error.message });
  }
}

for (const path of ["/", "/about/", "/contact/", "/developers/", "/sitemap/", "/llms.txt", "/llms-full.txt"]) {
  pageUrls.add(new URL(path, root).href);
}

const urls = [...pageUrls];
let cursor = 0;
const results = [];
// Keep the public WordPress origin below its DB connection ceiling. The prior
// eight-worker crawl briefly returned transient 500 Database Error pages that
// disappeared on sequential rechecks. A single worker makes the audit safer
// and keeps each recorded response representative of an ordinary visitor.
const workers = Array.from({ length: 1 }, async () => {
  while (cursor < urls.length) {
    const url = urls[cursor++];
    try {
      const response = await request(url);
      const body = await response.text();
      const contentType = response.headers.get("content-type") || "";
      if (!contentType.toLowerCase().includes("text/html")) {
        results.push({ url, finalUrl: response.url, status: response.status, contentType, nonHtml: true });
        continue;
      }
      const head = body.match(/<head\b[^>]*>([\s\S]*?)<\/head>/i)?.[1] || "";
      const main = body.match(/<main\b[^>]*>([\s\S]*?)<\/main>/i)?.[1] || body.match(/<body\b[^>]*>([\s\S]*?)<\/body>/i)?.[1] || body;
      const titleTags = [...head.matchAll(/<title\b[^>]*>([\s\S]*?)<\/title>/gi)].map(m => stripMarkup(m[1]));
      const metaTags = [...head.matchAll(/<meta\b[^>]*>/gi)].map(m => m[0]);
      const links = [...head.matchAll(/<link\b[^>]*>/gi)].map(m => m[0]);
      const metaValues = (key, attr = "name") => metaTags.filter(tag => attribute(tag, attr).toLowerCase() === key.toLowerCase()).map(tag => attribute(tag, "content"));
      const canonical = links.filter(tag => attribute(tag, "rel").toLowerCase().split(/\s+/).includes("canonical")).map(tag => attribute(tag, "href"));
      const headings = [...main.matchAll(/<h([1-6])\b[^>]*>([\s\S]*?)<\/h\1>/gi)].map(m => ({ level: Number(m[1]), text: stripMarkup(m[2]) }));
      const images = [...main.matchAll(/<img\b[^>]*>/gi)].map(m => ({ src: attribute(m[0], "src") || attribute(m[0], "data-src"), alt: attribute(m[0], "alt"), hasAlt: /\balt\s*=/i.test(m[0]), width: attribute(m[0], "width"), height: attribute(m[0], "height"), loading: attribute(m[0], "loading") }));
      const text = stripMarkup(main);
      const schemaScripts = [...head.matchAll(/<script\b[^>]*type\s*=\s*["']application\/ld\+json["'][^>]*>([\s\S]*?)<\/script>/gi)].map(m => m[1]);
      const schemaTypes = schemaScripts.flatMap(source => {
        try {
          const value = JSON.parse(source);
          const nodes = value?.["@graph"] || [value];
          return nodes.flatMap(node => Array.isArray(node?.["@type"]) ? node["@type"] : node?.["@type"] ? [node["@type"]] : []);
        } catch { return ["invalid-jsonld"]; }
      });
      results.push({
        url, finalUrl: response.url, status: response.status, contentType,
        title: titleTags, description: metaValues("description"), robots: metaValues("robots"),
        canonical, ogTitle: metaValues("og:title", "property"), ogDescription: metaValues("og:description", "property"),
        ogImage: metaValues("og:image", "property"), ogImageAlt: metaValues("og:image:alt", "property"),
        twitterCard: metaValues("twitter:card"), twitterTitle: metaValues("twitter:title"), twitterImage: metaValues("twitter:image"),
        h1: headings.filter(item => item.level === 1), headings, imageCount: images.length,
        imagesMissingAlt: images.filter(image => !image.hasAlt || !image.alt.trim()), imageSamples: images.slice(0, 8),
        schemaTypes, schemaCount: schemaScripts.length, wordCount: text.split(/\s+/).filter(Boolean).length,
        mainForms: (main.match(/<form\b/gi) || []).length,
        cssLeak: /body\.insx-theme|\.insx-a-sec\s*\{/i.test(main),
        oldProductFocus: /WordPress\s*(?:&|and)\s*WooCommerce\s+analytics/i.test(titleTags.join(" ") + " " + (metaValues("description")[0] || "")),
        xRobotsTag: response.headers.get("x-robots-tag") || "",
      });
    } catch (error) {
      results.push({ url, error: error.message });
    }
  }
});

await Promise.all(workers);
results.sort((a, b) => a.url.localeCompare(b.url));
const htmlResults = results.filter(item => !item.nonHtml && !item.error && item.contentType?.toLowerCase().includes("text/html"));
const count = predicate => htmlResults.filter(predicate).length;
const duplicates = field => htmlResults.filter(item => (item[field] || []).length > 1).map(item => ({ url: item.url, values: item[field] }));
const report = {
  generatedAt: new Date().toISOString(), root: root.href, host,
  summary: {
    sitemapFiles: sitemapResults.length, sitemapResults, discoveredUrls: urls.length,
    htmlPages: htmlResults.length, nonHtml: results.filter(item => item.nonHtml).length,
    fetchErrors: results.filter(item => item.error), httpErrors: results.filter(item => item.status >= 400),
    duplicateTitle: duplicates("title"), duplicateDescription: duplicates("description"),
    duplicateCanonical: duplicates("canonical"), duplicateRobots: duplicates("robots"),
    duplicateOgTitle: duplicates("ogTitle"), duplicateOgDescription: duplicates("ogDescription"),
    duplicateOgImage: duplicates("ogImage"), duplicateTwitterCard: duplicates("twitterCard"),
    missingTitle: count(item => !(item.title || []).length), missingDescription: count(item => !(item.description || []).length),
    missingCanonical: count(item => !(item.canonical || []).length), h1NotExactlyOne: htmlResults.filter(item => item.h1?.length !== 1).map(item => ({ url: item.url, h1: item.h1 })),
    noSchema: count(item => !item.schemaCount), imageCount: htmlResults.reduce((sum, item) => sum + item.imageCount, 0),
    imagesMissingAlt: htmlResults.flatMap(item => item.imagesMissingAlt.map(image => ({ url: item.url, ...image }))),
    cssLeak: htmlResults.filter(item => item.cssLeak).map(item => item.url),
    oldWordPressWooFocus: htmlResults.filter(item => item.oldProductFocus).map(item => ({ url: item.url, title: item.title, description: item.description })),
    titleLengthOutside30to60: htmlResults.filter(item => !(item.title || [])[0] || item.title[0].length < 30 || item.title[0].length > 60).map(item => ({ url: item.url, title: item.title?.[0], length: item.title?.[0]?.length || 0 })),
    descriptionLengthOutside120to170: htmlResults.filter(item => !(item.description || [])[0] || item.description[0].length < 120 || item.description[0].length > 170).map(item => ({ url: item.url, description: item.description?.[0], length: item.description?.[0]?.length || 0 })),
    shortContentUnder300Words: htmlResults.filter(item => item.wordCount < 300).map(item => ({ url: item.url, wordCount: item.wordCount, title: item.title?.[0] })),
  },
  pages: results,
};
process.stdout.write(JSON.stringify(report, null, 2));

