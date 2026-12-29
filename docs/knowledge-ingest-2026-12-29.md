# Insightistic public website knowledge ingest

Updated 29 December 2026, Asia/Dhaka. This package is a public-content reference for the WPistic ecosystem AI knowledge memory. It contains marketing-site material and release-status context only.

## Summary

Firecrawl crawl `01a2bf27-9fef-752f-bace-96128bb2ddb8` completed on 29 December. It returned 103 public same-site page records, all with HTTP 200. The ingest generated 103 articles, 310 source-linked retrieval chunks and seven content sections. It excludes authenticated app routes and customer records.

All 103 Firecrawl page responses came from cache. Their individual cache timestamps range from 2026-12-28 18:31:58 UTC to 21:38:42 UTC, which is 29 December in Asia/Dhaka. The About and Contact page text reflects the reported repairs. The full direct production route audit and focused browser checks provide separate live verification. This crawl timestamp does not prove Firecrawl fetched every page from origin during the 29 December job.

## Output

The local package is at `D:\All Projects\WPISTIC-GALAXY-ECOSYSTEM\INSIGHTISTIC\INSIGHTISTIC WEBSITE\sitewide-20261228\.firecrawl\www.insightistic.com\`.

- `index.md` describes the latest public crawl and links to its 103 source pages.
- `sources.json` contains each page's URL, canonical, title, summary, HTTP status, headings, images, links, social fields and Firecrawl cache provenance.
- `knowledge-base.json` contains the full sectioned ingest shape.
- `chunks.jsonl` contains 310 source-linked passages.
- `runs/2026-12-29-01a2bf27-9fef-752f-bace-96128bb2ddb8/manifest.json` records counts, requested page limit and cache details.
- `runs/2026-12-29-01a2bf27-9fef-752f-bace-96128bb2ddb8/ecosystem-ingest.json` is the sectioned package prepared for the ecosystem memory.
- `runs/2026-12-29-01a2bf27-9fef-752f-bace-96128bb2ddb8/pages/` contains the extracted page Markdown.
- `incoming/crawl-2026-12-29-01a2bf27.json` preserves the original Firecrawl response.
- `archive/2026-12-28/` preserves the previous root-level aggregate indexes before refresh.
- The prior dated 28 December run remains intact. Its 33 historical or unreferenced Markdown files are excluded from the current source list and chunks.

## Sections

| Section | Articles |
| --- | ---: |
| Company and policies | 10 |
| Discovery and machine-readable resources | 11 |
| Guides and product updates | 19 |
| Home | 1 |
| Integrations and developer resources | 2 |
| Plans and agencies | 8 |
| Product and business intelligence | 52 |
| **Total** | **103** |

All 103 records were HTTP 200 and supplied a page body. This extraction does not establish Google indexing, search rankings or complete discovery of every possible public URL.

## Update and release facts for the ecosystem handoff

- Stable customer release 4.4.0 is live in the API What's New feed with `notify=true`. The feed reports API build `9c11c4843415950eff37ef4445ece3f0ba9320e8`. The content-only feed deployment ran no application database migration.
- The Agency Pro owner popup remains suppressed by the deployed branded-workspace rule. App PR #276 is open, mergeable and unmerged. Production once-only acceptance still requires the owner-controlled merge and frontend deployment.
- The production Insightistic marketing website uses the `insightistic-marketing-v3` theme, observed at version 1.9.4. The About and Contact layout fixes and metadata repairs were published selectively after a full backup. The route audit is in `docs/site-audit-2026-12-29.md`.
- The release number, API build, theme version and WordPress plugin version are separate tracks.
- Search Console figures through 25 December are a pre-refresh domain-property baseline and include subdomains. They show 4 clicks and 2,855 impressions in the settled 28-day period.
- The sectioned package is local and prepared for sharing. Remote ingestion into the ecosystem AI memory has not been confirmed because no connected memory destination was available in this workflow.

## Limitations and exclusions

The crawl was configured for up to 120 pages and found 103. Firecrawl served cached page results with timestamps in the range recorded above. Live route coverage was verified independently by the production Playwright run across 83 route entries at desktop and mobile sizes. The Firecrawl corpus is for public product and website reference, not a substitute for that browser verification.

No authenticated app routes, credentials, CRM data or customer workspaces are included. The existing package is not a runtime retrieval index and has not been ingested into a remote ecosystem memory service. Review this sectioned export before transferring it to the intended destination.

## Sources

- https://www.insightistic.com/
- See `sources.json` for all 103 canonical and same-site source records.
- See `docs/site-audit-2026-12-29.md` for production route, SEO, PageSpeed, Search Console and release evidence.

## Rerun inputs

workflow: firecrawl-knowledge-base and firecrawl-knowledge-ingest
url: https://www.insightistic.com/
format: sectioned JSON, source-linked JSONL chunks, and Markdown pages
max_pages: 120
output_dir: .firecrawl/www.insightistic.com/
crawl_id: 01a2bf27-9fef-752f-bace-96128bb2ddb8
## Google Search Console index status

Google Search Console showed the sitemap index successful and last read on 29 December with 82 discovered pages. The home, About, Contact and Developer Guide URLs are indexed. Their priority recrawl requests were accepted into Google's queue, so updated search snippets remain pending a later Google crawl.