# Insightistic website and release audit

Updated 29 December 2026, Asia/Dhaka. The WordPress marketing website, hosted app and API are separate release surfaces.

## Work completed

The public WordPress site was backed up before the live website repairs. The production refresh addresses the supplied About and Contact screenshots, route-wide metadata gaps and the standalone Developer Guide metadata.

- About renders without leaked CSS source text and follows the current site design system.
- Contact renders one contact message form inside the main content. The newsletter form in the shared footer is separate and remains available for subscriptions.
- Shared page templates and footer styling were checked on the primary pages and across the responsive route run.
- The Developer Guide now has one title, description and canonical, complete Open Graph and Twitter image metadata including image alt text, and Organization, WebSite, WebPage and TechArticle JSON-LD.
- The live SEO override is version 1.3.3. It supplies missing social-image alternatives and prevents duplicate social image tags in WordPress output.
- The public sitemap and robots responses were rechecked after the update and Hostinger cache was cleared.

The existing homepage title is “AI Business Intelligence for Teams | Insightistic”. The site positions Insightistic around business intelligence, Agent JOLLEY, search and website visibility, agency reporting and business workflows. WordPress and WooCommerce are supported connectors and audiences. They are not the entire product.

## Production route and responsive checks

The sitemap crawl fixture contains 83 route entries. It expects HTTP 200 for 82 public pages and HTTP 404 for the intentionally missing /cart page. The test visited every entry at 1440×1000 and 390×844, for 166 route-and-viewport responses.

Command: pnpm exec playwright test tests/e2e/production-a2z.spec.ts

Result: 3 passed in 4.7 minutes.

For every expected-200 route, the test checked the document title, exactly one visible H1, shared footer, missing alt attributes on visible images, horizontal overflow, one description, one canonical, one each of the required Open Graph and Twitter fields, at least one JSON-LD script, and leaked stylesheet text. It scrolled each page and waited for reveal animations before checking that visible content was no longer transparent. Focused checks confirmed the About template and exactly one Contact form inside main.ins-contact. The eight core pages also checked their target titles, social-image delivery, Organization/WebPage graph references, sitemap and robots policy.

This is broad automated route and responsive coverage. The supplied About and Contact defects also received targeted visual browser checks on desktop and mobile. This run does not represent a hand-reviewed pixel-by-pixel visual sign-off for every article, campaign and category page, nor an editorial rewrite of every crawled article.

## SEO, discovery and content evidence

robots.txt returns HTTP 200 and includes Content-Signal: search=yes, ai-train=yes, ai-input=yes. It lists the sitemap index and three child sitemaps. The index and child sitemaps return HTTP 200. This is the current voluntary content signal and differs from the older screenshot showing ai-train=no.

The route suite verifies one description and canonical, Open Graph and Twitter titles, descriptions and images, image alt metadata, and at least one structured-data script on all 82 expected-200 pages. The homepage graph includes Organization and WebPage entities. The Developer Guide now has a dedicated TechArticle entity. An external Rich Results or schema validator has not been run, so schema eligibility and rich-result presentation are not claimed.

Google and Bing screenshots supplied on 28 December still showed older snippets, including a WordPress and WooCommerce Analytics title. The live HTML has been updated. Search engines choose when to recrawl and may continue showing earlier snippets. A metadata change cannot guarantee rankings or traffic growth.

Search Console property sc-domain:insightistic.com includes subdomains. Its latest settled 28-day window ended 25 December 2026, before these website repairs.

| Measure | Current 28 days | Previous 28 days |
| --- | ---: | ---: |
| Clicks | 4 | 12 |
| Impressions | 2,855 | 1,100 |
| CTR | 0.14% | 1.09% |
| Average position | 39.67 | 42.03 |

Search Console shows three pages competing for “woocommerce analytics” and seven for “woocommerce analytics report”. Map page-query intent, links and traffic before consolidating or redirecting any URLs. The paid Ahrefs project lookup was blocked by the connected account plan. Free Domain Rating readings were 3.2 for Insightistic, 3.2 for WPistic and 11.0 for WordPressistic. Domain Rating is not a traffic measure.

The refreshed Firecrawl package contains 103 public same-site pages, 103 source records, 310 source-linked chunks and seven content groups. All page responses were HTTP 200. The 29 December crawl returned Firecrawl cache hits for all 103 pages, with source cache timestamps from 18:31:58Z to 21:38:42Z on 28 December, corresponding to 29 December in Asia/Dhaka. About and Contact text reflects the reported repairs. Cache hits do not prove an origin fetch during this crawl. The independent production route suite verifies the live pages. The package excludes authenticated app pages and customer information. See the refreshed local ingest output.

Cross-brand due work from the supplied search screenshots includes aligning the Insightistic product descriptions on WPistic and WordPressistic pages with the current business-intelligence positioning, correcting the WordPressistic publisher reference in structured data, and reviewing social-card metadata. Those are separate public properties and are not changed by this Insightistic website deployment.

## PageSpeed and Agentic Browsing

The last completed PageSpeed Insights lab run was captured on 29 December at 3:18 AM, before the latest website metadata fixes. It reported the following scores on both mobile and desktop.

| Category | Mobile | Desktop |
| --- | ---: | ---: |
| Performance | 94 | 94 |
| Accessibility | 100 | 100 |
| Best Practices | 96 | 96 |
| SEO | 100 | 100 |
| Agentic Browsing | 3/3 | 3/3 |

Field Core Web Vitals data was unavailable. Lab metrics were mobile FCP 2.0 s, LCP 2.0 s, TBT 120 ms and CLS 0.017. Desktop FCP was 0.5 s, LCP 0.5 s, TBT 120 ms and CLS 0.002. The report highlighted cache lifetimes, image delivery, render-blocking and unused JavaScript, main-thread work and non-composited animations. Best Practices reported browser errors, including sign-in and Microsoft Clarity configuration requests.

A fresh PageSpeed analysis was started in Edge at 5:48 AM. A second run at 6:15 AM generated a new report for mobile and desktop. Both runs remained on the loading screen without scores. The latest run is recorded as incomplete. The 94 score is a pre-fix benchmark and must not be presented as a fresh post-deployment measurement. On the final 29 December pass, direct Google PageSpeed Insights API requests returned HTTP 429 for both mobile and desktop, so that attempt produced no additional scores.

- [Last completed mobile report](https://pagespeed.web.dev/analysis/https-www-insightistic-com/d0muq24p8b78k3mkkdigd4?form_factor=mobile)
- [Last completed desktop report](https://pagespeed.web.dev/analysis/https-www-insightistic-com/d0muq24p8b78k3mkkdigd4?form_factor=desktop)
- [Incomplete 5:48 AM mobile analysis](https://pagespeed.web.dev/analysis/https-www-insightistic-com/pcoybzs0lm3kz7kb61u1hp?form_factor=mobile)
- [Incomplete 6:15 AM mobile analysis](https://pagespeed.web.dev/analysis/https-www-insightistic-com/zyt6bqioivmmbsg9kubr3u?form_factor=mobile)
- [Incomplete 6:15 AM desktop analysis](https://pagespeed.web.dev/analysis/https-www-insightistic-com/zyt6bqioivmmbsg9kubr3u?form_factor=desktop)

## V4.4.0 release note and production popup

The hosted API What's New feed returns stable customer release 4.4.0, dated 28 December, with notify=true. It lists AI Studio and Article Generator, Agency Pro branding and SMTP, and the eight requested business connection options. The feed returns API build 9c11c4843415950eff37ef4445ece3f0ba9320e8. This was a content-only feed update. No application database migration ran.

The Agency Pro owner account was checked on production desktop and mobile. The feed is available, but the popup remains suppressed by the deployed branded-workspace rule. GitHub app PR #276 is open, mergeable and unmerged with the popup audience fix. The repository reserves merges for the owner. The positive production popup, persisted dismissal, fresh-login suppression and later-version reappearance have not passed E2E acceptance.

The local release-dialog browser scenarios passed on desktop light mode and mobile dark mode. The focused release notice suite passed four tests. These use simulated account and API state. They confirm the interaction logic in the local build, but they do not substitute for the production owner-account test.

## Backups, release boundary and data safety

The Hostinger full website files-and-database backup was confirmed before publication. The production refresh did not change a WordPress database, billing record or customer workspace. No Contact form submission, email announcement or purchase was sent. The website and app releases are separate. App PR #276 was not merged or deployed by this website refresh.

The active production theme is insightistic-marketing-v3 version 1.9.4. The website source follow-up must preserve production drift. The live homepage file matched the source reviewed for this deployment, while 26 other theme files had intentional source differences. The homepage was not replaced as part of the metadata update.

## Next release and optimization work

1. Review and merge app PR #276 as owner. Deploy its frontend through the approved app release process.
2. Repeat the 4.4.0 release popup test in the actual Agency Pro owner account at desktop and mobile sizes. Acknowledge once, reload, sign in in a fresh session, confirm the same version stays dismissed, then verify a later version becomes eligible. Confirm client custom domains do not receive a platform-branded prompt.
3. Rerun PageSpeed Insights after the website refresh has stabilized. Address the measured image, cache, unused-JavaScript and main-thread opportunities. Treat 99–100 as an optimization target, not an outcome guarantee.
4. Collect field Core Web Vitals when sufficient real-user traffic exists. Recheck with Search Console and fresh Google/Bing snippets after recrawl.
5. Map competing WooCommerce pages and internal links before any consolidation. Build content briefs for website intelligence, AI visibility, technical audits, agency reporting and integrations. Review and rewrite the content library by intent; the route audit did not rewrite every article.
6. Review and transfer the refreshed 103-page Firecrawl package to the intended ecosystem AI memory. The sectioned export is prepared locally, while remote ingestion remains unconfirmed because no connected memory destination was available in this workflow.
7. Review WPistic and WordPressistic Insightistic pages, social metadata and schema as a separate cross-property release.
## Google Search Console index verification

Google Search Console currently reports the sitemap index `https://www.insightistic.com/sitemap.xml` as Success, submitted and last read on 29 December 2026, with 82 discovered pages. The child sitemaps are also Success. The pages sitemap reports 35 pages, posts 42 and taxonomies 5. Google URL Inspection reports the homepage, About, Contact and Developer Guide as indexed. A live URL test for the homepage said it is available to Google and can be indexed. Priority recrawl requests for those four URLs were accepted and placed in Google's queue. This is a request for a new crawl, not confirmation that the snippets have already changed.