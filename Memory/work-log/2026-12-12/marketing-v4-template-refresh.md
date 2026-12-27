# Insightistic marketing V4 template refresh · 12 December 2026

- Scope: public marketing WordPress theme and campaign templates. The live standalone homepage is the visual reference.
- Start: `wpistic/insightistic-sitewide-v4` at website `origin/main` `18265990089cd3f1f223a2a7cc353ac656218f81`. The original owner checkout has local edits and is separate.
- Public audit: homepage and developer guide have standalone documents. Features, integrations, agency, pricing, LTD, knowledge base, contact, blog and legal pages use the marketing theme. Giveaway has its own landing loader.
- Verification: isolated WordPress fixture, representative template families, Paper and Ink, responsive and keyboard checks, reduced motion, and markup/URL comparisons. No live submissions.

## Candidate and verification

- Theme candidate `1.9.0` carries the homepage's Paper and Ink colors, locally served Bricolage Grotesque, DM Sans and IBM Plex Mono, and shared display preferences. It uses the homepage's storage keys so the choice follows same-origin navigation. The dialog opens on request, restores trigger focus and uses the bottom-sheet layout on phones.
- The existing WordPress menu, route and content selection stay in place. Standalone templates load selected theme assets instead of the full WordPress header/footer. The developer guide starts from the current production document and retains its original copy, anchor links, REST and MCP links, canonical and sitemap. There is a separate developer-reference candidate to reconcile if it ships first.
- Disposable QA uses WordPress 7.2/PHP 8.3, MariaDB, the actual Formistic plugin with synthetic pages, localhost and blocked third-party browser requests. No remote forms, embeds or trackers were exercised. The local Formistic copy emits a pre-existing early translation notice in PHP debug mode. The test server records it without displaying it. The fixture cannot attest to deployed widget markup, payment, or third-party form processing.
- To reproduce, install `tests/fixtures/install-editorial.php` in the disposable editorial stack described in `docs/EDITORIAL-V4-STAGING-GATE-2026-12-05.md`. Create the `insightistic-marketing-v3` symlink to the installed test theme, install the Giveaway MU loader and folder, copy the Black Friday and Formistic plugin folders, and copy the developer guide to `/developers/index.html`. Run `tests/fixtures/install-marketing-v4.php` in the container. Set both `EDITORIAL_FIXTURE_URL` and `MARKETING_V4_FIXTURE_URL` to the fixture URL, then run `npm ci` and `npm run test:e2e`.

- Result: 19 Playwright tests passed. The new matrix checks 18 routes in both themes at 320, 390, and 1440 px. It also checks persisted choices, keyboard navigation, Escape and focus return, reduced motion, pricing cadence, contact markup and the required 404. PHP and JavaScript syntax checks and Git whitespace checks passed.

## Release and rollback

| Surface | Verified state on 12 December |
| --- | --- |
| Website GitHub main | `18265990089cd3f1f223a2a7cc353ac656218f81`. Connected identity has read access, with no push permission. |
| Public homepage | Served live standalone V4. It remains the source of truth for the visual system. |
| Public WordPress theme | `insightistic-marketing-v3` serves version `1.8.0` assets. Repository baseline is `1.8.1`. |
| Standalone routes | Current developer guide, Giveaway MU plugin and Black Friday plugin respond independently. The served Giveaway title, description and robots metadata differ from the tracked plugin template. |
| Customer dashboard and API | Outside this release. |

1. Review and merge the candidate into the website repository using a write-enabled account. Apply only the reviewed presentation changes to the current hosting files. Reconcile the theme's live drift, the exact Giveaway layout and metadata, and any newer developer-guide change before packaging. Avoid replacing the active files wholesale from an older source tree. Keep its directory name `insightistic-marketing-v3`, the static homepage rule and all existing SEO, Formistic and consent settings.
2. Snapshot affected hosting files and verify the archive. On staging, publish the shared assets first, then the native theme markup and separately owned landing-file presentation changes. A production release should repeat the staging smoke on native, developer and campaign routes with real public HTML, canonical and schema checks, keyboard and both theme checks, and form rendering without submissions.
3. To roll back, restore the verified previous changed theme files, static developer document, and affected campaign templates. Purge the affected page and asset caches, then confirm the homepage, pricing, contact, developer guide, and campaign URLs. The release has no schema change.
