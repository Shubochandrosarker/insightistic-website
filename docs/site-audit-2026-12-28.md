# Insightistic public website audit · 28 December 2026 (Dhaka)

Review branch only. Production still serves the prior templates. [URL inventory and findings](crawl-2026-12-28.csv)

## What was measured

A single public GET crawl followed the [index](https://www.insightistic.com/sitemap.xml), [pages](https://www.insightistic.com/sitemap-pages.xml), posts and taxonomy feeds. The [HTML sitemap](https://www.insightistic.com/sitemap/), [homepage](https://www.insightistic.com/), robots, LLM discovery files and linked destinations were checked separately. The inventory contains 35 pages, 42 posts and 5 taxonomy URLs. An additional 18 distinct internal paths found in links ended at HTTP 200. The privacy shortcut redirected to /privacy-policy/. Exact inbound counts exclude self links. Pages behind login and arbitrary query combinations are outside this public crawl.

All 82 returned 200, had self-referencing canonicals, index/follow directives, distinct titles and parseable JSON-LD. Image alt attributes were present. Content quality, actual indexing, visual stability and rich result eligibility require separate verification. Search Console and Ahrefs reporting were unavailable on the connected plans. Rankings, clicks, conversion rates and field Core Web Vitals are UNKNOWN.

## Findings and changes

| Priority | Baseline evidence | Candidate and review |
| --- | --- | --- |
| High | 79 pages contained promotion countdown markup. The live home uses a separate design. | Reuse the homepage type, navigation, palette, Paper and Ink preferences, accessible menu and shared layouts. Replace the old timer with a stable action. Check the live static home routing separately. |
| High | Three posts had two H1s. Five pages shared one description. Giveaway lacked a social image. | Keep the template heading and demote in-body H1s. Add targeted snippet fallbacks, protect restricted content and supply preview images. Inspect rendered HTML with the installed SEO plugin and campaign overrides active. |
| High | The standalone /developers/ document was outside the XML inventory. Product Tour and Jolly Podcast had roughly six and ten main words. | Add discovery links and workflow guidance. Keep access-restricted content out of generated summaries. Check the actual standalone page at rollout. Decide whether to add verified podcast episodes or consolidate the page. |
| High | Mobile article tables and the About layout overflowed during replay. Two credit grids extended 16 px beyond a 320 px screen. | Keep table scrolling inside the article, constrain the layout and stack narrow credit tiles. Test keyboard scrolling, navigation, brand preferences, signup, pricing and campaign form submissions in staging. |
| Medium | 162 images across 79 documents lacked explicit dimensions. | Shared logo dimensions address 158 repeated instances in the templates. Inspect the four remaining content instances on the AI business intelligence, AppSumo and OpenAI posts. Verify final markup after image optimization plugins run. |
| Medium | 13 titles over 65 characters, 13 descriptions under 100 and one over 165 (coupon review). | Review by search intent and actual snippet. These are editorial flags, not ranking thresholds. Retain specific topic and audience terms. |
| Medium | Six exact URLs received no links from other sitemap documents. | Review the CSV rows marked internal links. Blog pagination was outside the inventory. Link relevant guides from topic hubs and confirm seasonal campaign status before promoting any offer. |

The three duplicate headings were on AI-powered WordPress analytics, ecommerce KPIs and white-label SEO reporting. Those articles plus Black Friday and Jolly Podcast shared the generic description. The zero-inbound candidates were Black Friday, the analytics plugin explainer, business intelligence, Jolly Podcast, the OpenAI 372 article and the UK WooCommerce article.

## Performance, AI search and trust

The sampled median TTFB was about 0.55 s and p90 about 0.88 s from one connection environment. The homepage HTML was 259,977 bytes. Repeat cold and warm mobile measurements with third-party scripts enabled. Collect LCP, INP and CLS at the 75th percentile by template before and after release. Check font requests, hero image priority, oversized media, unused assets and script execution before adding more preload hints.

Keep public answers in crawlable HTML with contextual links. The branch preserves search access and the stated training preference, removes volatile offer claims from generated discovery summaries and points readers to authoritative product pages. Treat llms.txt as optional. [Google's AI search guidance](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide) applies to the public pages. Validate visible price, plan, product and FAQ text against structured data and the current billing catalog. Label illustrative dashboard values, check placeholder counters with and without JS, and verify time-sensitive offer language on the separate homepage and campaign documents. No ranking or AI citation lift is assumed.

## Local acceptance and rollout

The browser replay used captured public bodies, local PHP template parts with WordPress helper fixtures, local assets and the standalone surfaces. The existing homepage remained the design reference. The other 81 URLs plus Developers passed 164 desktop Paper and mobile Ink checks. A targeted matrix added 56 checks at 320, 390, 1024 and 1440 px across 14 routes. The checks covered one primary heading, theme state, available preferences and page width. Six promotion tests passed. Changed PHP files passed syntax checks. A full installed WordPress environment and third-party form submissions remain unverified.

Before publishing, snapshot WordPress files, database, active theme directory, campaign overrides and routing. Confirm the actual active directory (observed assets use insightistic-marketing-v3). Compare the static homepage, Developers, Black Friday and Giveaway against the release files. Carry over the reviewed visual changes while retaining current offers, forms and tracking. On staging, regenerate sitemap endpoints, check canonical and schema output, keyboard focus, mobile menus, dark mode, campaign submissions with test addresses and the checkout handoff. Inspect cache headers for logged-in visitors. Recrawl the entire inventory and compare with the CSV. After approval, monitor 404s, conversions and indexing. Roll back by restoring the saved theme and standalone documents together, restoring changed routing and purging only affected public cache entries.
