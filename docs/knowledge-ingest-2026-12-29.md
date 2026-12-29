# Insightistic public website knowledge ingest

Updated 29 December 2026. This package combines the prior Firecrawl source corpus with a verified deployment and release-status handoff. The Firecrawl content itself remains a 28 December snapshot.

## Summary

Firecrawl collected 100 public Insightistic website pages on 28 December 2026. All 100 returned HTTP 200. The extraction produced 100 source records, 100 complete ingest articles and 298 retrieval chunks grouped into six sections. The crawl excludes authenticated app pages and customer records.

The 29 December production follow-up fixed the About CSS leak, verified a single main Contact form, improved route-wide social metadata coverage and updated metadata and structured data for the standalone Developer Guide. These updates are recorded in the accompanying website audit. Because the crawl predates those changes, the markdown article source files do not yet reflect the post-update page HTML.

## Output

The full local package is at D:\All Projects\WPISTIC-GALAXY-ECOSYSTEM\INSIGHTISTIC\INSIGHTISTIC WEBSITE\sitewide-20261228\.firecrawl\www.insightistic.com\.

- index.md is the crawl overview and source index.
- sources.json contains 100 URL, canonical, title, summary, heading, image and link records.
- knowledge-base.json contains the 100-article sectioned ingest shape.
- chunks.jsonl contains 298 source-linked retrieval chunks.
- runs\2026-12-28-01a2be96-3e99-729e-8b89-c9c5f2a8cd15\manifest.json records crawl and processing totals.
- runs\2026-12-28-01a2be96-3e99-729e-8b89-c9c5f2a8cd15\ecosystem-ingest.json is the export prepared for the ecosystem memory ingest.
- runs\2026-12-28-01a2be96-3e99-729e-8b89-c9c5f2a8cd15\pages\ contains the extracted page Markdown.

## Sections

| Section | Articles |
| --- | ---: |
| Company and policies | 10 |
| Discovery and machine-readable resources | 10 |
| Guides and product updates | 17 |
| Integrations and developer resources | 2 |
| Plans and agencies | 8 |
| Product and business intelligence | 53 |
| **Total** | **100** |

All articles have a title, URL and content. The extraction reported zero failed HTTP pages and zero incomplete article records.

## Update and release facts for the ecosystem handoff

- The stable hosted customer release is 4.4.0. The API What's New feed reports notify=true and API build 9c11c4843415950eff37ef4445ece3f0ba9320e8. The versioned note is live, while the Agency Pro owner popup is not yet accepted in production because the branded-workspace suppression fix remains in open app PR #276.
- The marketing website is a separate WordPress release surface. Its active production theme was observed as insightistic-marketing-v3 version 1.9.4. The December 29 About, Contact and metadata repairs are documented in docs/site-audit-2026-12-29.md.
- Product release numbers, API build identifiers, WordPress theme versions and WordPress plugin versions are distinct version tracks.
- Search Console figures are a pre-refresh domain-property baseline. They include subdomains and show 4 clicks and 2,855 impressions in the settled 28-day window ending 25 December 2026.
- The open PR #276 must be merged by the owner before the Agency Pro owner popup and persistent once-only dismissal can be checked on production.
- The current knowledge export is local and prepared for sharing. It has not been ingested into a remote ecosystem memory service.

## Limitations and exclusions

The Firecrawl run is capped at 100 pages. Its pages directory has 133 Markdown files because 33 additional historical or unreferenced files were preserved. Only the 100 records in sources.json are included in chunks and ecosystem ingest. The extra files remain excluded pending provenance review. The crawl does not establish Google indexing or rankings.

No private app routes or customer data are included. The local export is not a production runtime knowledge index and does not confirm ingestion into an ecosystem AI memory service. Refresh the crawl after public-site releases, review the source URLs and metadata, then submit the sectioned export to the intended memory target.

## Sources

- https://www.insightistic.com/
- See sources.json for all 100 canonical source URLs.
- See docs/site-audit-2026-12-29.md for the production audit, page-level SEO evidence and remaining optimization work.

## Rerun inputs

workflow: firecrawl-knowledge-base and firecrawl-knowledge-ingest
url: https://www.insightistic.com/
format: sectioned JSON, source-linked JSONL chunks, and Markdown pages
max_pages: 100
output_dir: .firecrawl/www.insightistic.com/
crawl_id: 01a2be96-3e99-729e-8b89-c9c5f2a8cd15
