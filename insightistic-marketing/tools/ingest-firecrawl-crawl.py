from __future__ import annotations
import base64, json, pathlib, re, sys, unicodedata
from collections import Counter, defaultdict
from datetime import datetime, timezone
import textwrap

if len(sys.argv) not in (3, 4):
    raise SystemExit('usage: ingest-firecrawl-crawl.py <website-kb-root> <crawl-id> [requested-page-limit]')
root = pathlib.Path(sys.argv[1])
crawl_id = sys.argv[2]
requested_limit = int(sys.argv[3]) if len(sys.argv) == 4 else None
length_line = sys.stdin.buffer.readline()
if not length_line:
    raise SystemExit('missing payload length')
expected = int(length_line.strip())
payload = sys.stdin.buffer.read(expected)
if len(payload) != expected:
    raise SystemExit(f'incomplete payload: expected {expected}, got {len(payload)}')
raw = base64.b64decode(payload)
pages = json.loads(raw.decode('utf-8'))
extracted_at = datetime.now(timezone.utc).isoformat(timespec='seconds')
run_name = extracted_at[:10] + '-' + crawl_id
run = root / 'runs' / run_name
page_dir = run / 'pages'
page_dir.mkdir(parents=True, exist_ok=True)

def slugify(text: str) -> str:
    value = unicodedata.normalize('NFKD', text).encode('ascii', 'ignore').decode('ascii').lower()
    value = re.sub(r'[^a-z0-9]+', '-', value).strip('-')
    return value[:45] or 'page'

def classify(url: str) -> str:
    path = url.split('://', 1)[-1].split('/', 1)[-1].split('?', 1)[0].lower()
    if path in ('',): return 'Home'
    if any(x in path for x in ('integration', 'api', 'mcp', 'webhook', 'developer')): return 'Integrations and developer resources'
    if any(x in path for x in ('pricing', 'agency', 'ltd', 'appsumo', 'giveaway')): return 'Plans and agencies'
    if any(x in path for x in ('about', 'contact', 'company', 'ecosystem', 'legal', 'privacy', 'terms', 'cookies', 'security', 'subprocessor')): return 'Company and policies'
    if any(x in path for x in ('sitemap', 'robots', 'llms', 'feed')): return 'Discovery and machine-readable resources'
    if any(x in path for x in ('blog', 'category', 'knowledgebase', 'changelog', 'accessibility')): return 'Guides and product updates'
    return 'Product and business intelligence'

def split_chunks(markdown: str, max_chars: int = 3200):
    blocks = re.split(r'\n\s*\n', markdown.strip())
    result, current = [], []
    current_len = 0
    section = ''
    for block in blocks:
        block = block.strip()
        if not block: continue
        for line in block.splitlines():
            if line.lstrip().startswith('#'):
                section = line.lstrip('#').strip() or section
        if current and current_len + len(block) + 2 > max_chars:
            result.append((section or 'Page content', '\n\n'.join(current)))
            current, current_len = [], 0
        if len(block) > max_chars and not block.startswith('```'):
            lines = textwrap.wrap(block, width=max_chars, break_long_words=False, break_on_hyphens=False)
            for piece in lines:
                if current and current_len + len(piece) + 2 > max_chars:
                    result.append((section or 'Page content', '\n\n'.join(current)))
                    current, current_len = [], 0
                current.append(piece)
                current_len += len(piece) + 2
        else:
            current.append(block)
            current_len += len(block) + 2
    if current:
        result.append((section or 'Page content', '\n\n'.join(current)))
    return result

sources = []
all_chunks = []
sections = defaultdict(list)
statuses = Counter()
lines = []
for i, page in enumerate(pages, start=1):
    meta = page.get('metadata') or {}
    url = meta.get('sourceURL') or meta.get('url') or meta.get('canonicalUrl') or ''
    title = meta.get('title') or url or f'Page {i}'
    description = meta.get('description') or ''
    canonical = meta.get('canonicalUrl') or url
    status = meta.get('statusCode')
    statuses[str(status or 'unknown')] += 1
    md = page.get('markdown') or ''
    rel = pathlib.Path('runs') / run_name / 'pages' / f'{i:03d}-{slugify(title)}.md'
    front = {
        'title': title,
        'source': url,
        'canonical': canonical,
        'description': description,
        'extracted_at': extracted_at,
        'status_code': status,
    }
    text = '---\n' + '\n'.join(f'{k}: {json.dumps(v, ensure_ascii=False)}' for k, v in front.items()) + '\n---\n\n' + md.rstrip() + '\n'
    (root / rel).parent.mkdir(parents=True, exist_ok=True)
    (root / rel).write_text(text, encoding='utf-8')
    headings = meta.get('headings') or []
    info = {
        'url': url, 'title': title, 'description': description, 'canonical': canonical,
        'statusCode': status, 'markdownPath': rel.as_posix(), 'headings': headings,
        'links': page.get('links') or [], 'images': page.get('images') or [],
        'ogTitle': meta.get('og:title') or meta.get('ogTitle'),
        'ogDescription': meta.get('og:description') or meta.get('ogDescription'),
        'ogImage': meta.get('og:image') or meta.get('ogImage'),
        'robots': meta.get('robots'),
        'cacheState': meta.get('cacheState'),
        'cachedAt': meta.get('cachedAt'),
    }
    sources.append(info)
    category = classify(url)
    sections[category].append({
        'title': title, 'url': url, 'section': category, 'content': md,
        'metadata': {'description': description, 'canonical': canonical, 'statusCode': status, 'headings': headings, 'markdownPath': rel.as_posix()},
    })
    for ci, (section, content) in enumerate(split_chunks(md), start=1):
        all_chunks.append({'id': f'{i:03d}-{ci:03d}', 'source': url, 'title': title, 'section': section, 'content': content})
    lines.append(f'- [{title}]({rel.as_posix()}) — {url}')

(root / 'sources.json').write_text(json.dumps(sources, ensure_ascii=False, indent=2) + '\n', encoding='utf-8')
(root / 'chunks.jsonl').write_text(''.join(json.dumps(x, ensure_ascii=False) + '\n' for x in all_chunks), encoding='utf-8')
knowledge = {
    'source': 'Insightistic public website',
    'url': 'https://www.insightistic.com/',
    'extractedAt': extracted_at,
    'totalArticles': len(pages),
    'sections': [{'name': name, 'articles': articles} for name, articles in sorted(sections.items())],
}
encoded = json.dumps(knowledge, ensure_ascii=False, indent=2) + '\n'
(run / 'ecosystem-ingest.json').write_text(encoded, encoding='utf-8')
(root / 'knowledge-base.json').write_text(encoded, encoding='utf-8')
manifest = {
    'workflow': 'firecrawl-knowledge-base + firecrawl-knowledge-ingest',
    'source': 'https://www.insightistic.com/', 'crawlId': crawl_id,
    'extractedAt': extracted_at, 'pages': len(pages), 'statusCounts': dict(statuses),
    'chunkCount': len(all_chunks), 'sourceRecordCount': len(sources),
    'requestedLimit': requested_limit,
    'cacheStateCounts': dict(Counter(str((p.get('metadata') or {}).get('cacheState') or 'unknown') for p in pages)),
    'cacheTimeRange': [min((p.get('metadata') or {}).get('cachedAt') for p in pages if (p.get('metadata') or {}).get('cachedAt')), max((p.get('metadata') or {}).get('cachedAt') for p in pages if (p.get('metadata') or {}).get('cachedAt'))] if any((p.get('metadata') or {}).get('cachedAt') for p in pages) else [],
    'output': {'pages': f'runs/{run_name}/pages/', 'sources': 'sources.json', 'chunks': 'chunks.jsonl', 'ingest': f'runs/{run_name}/ecosystem-ingest.json'},
}
(run / 'manifest.json').write_text(json.dumps(manifest, ensure_ascii=False, indent=2) + '\n', encoding='utf-8')
index = f'''# Insightistic public website knowledge base\n\nLatest crawl collected {len(pages)} public pages from the sitemap and linked pages on {extracted_at}. Crawl ID `{crawl_id}`. The collection is for product reference and internal ecosystem retrieval. It does not establish Google index status or exhaustive coverage of private app routes.\n\n## Coverage\n\n- HTTP status counts: {', '.join(f'{k}: {v}' for k, v in sorted(statuses.items()))}\n- RAG-ready chunks: {len(all_chunks)}\n- Source records: {len(sources)}\n- Full content: `runs/{run_name}/pages/`\n- Ecosystem ingest package: `runs/{run_name}/ecosystem-ingest.json`\n\n## Output structure\n\n- `sources.json` has per-page canonical, title, summary, status, headings, image and link references.\n- `chunks.jsonl` has source-linked passages for retrieval.\n- `knowledge-base.json` has the complete sectioned ingest shape for the WPistic ecosystem AI knowledge memory.\n- `runs/{run_name}/manifest.json` records this crawl and processing run.\n\n## Sources\n\n''' + '\n'.join(lines) + f'''\n\n## Rerun inputs\n\n- workflow: `firecrawl-knowledge-base` and `firecrawl-knowledge-ingest`\n- source: `https://www.insightistic.com/`\n- goal: reference and RAG preparation\n- depth: thorough, sitemap included; requested maximum {requested_limit or 'not recorded'} pages; {len(pages)} pages collected\n- output_dir: `.firecrawl/www.insightistic.com/`\n'''
(root / 'index.md').write_text(index, encoding='utf-8')
(run / 'index.md').write_text(index, encoding='utf-8')
print(json.dumps({'pages':len(pages),'statuses':dict(statuses),'chunks':len(all_chunks),'run':str(run),'bytes':len(raw)}))