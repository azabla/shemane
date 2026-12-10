#!/usr/bin/env python3
"""Require a healthy database and a rendered storefront with its built assets."""

import argparse
import json
from html.parser import HTMLParser
from urllib.error import HTTPError
from urllib.parse import urljoin, urlsplit
from urllib.request import HTTPRedirectHandler, Request, build_opener


class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


class AssetLinks(HTMLParser):
    def __init__(self, page_url):
        super().__init__()
        self.page_url = page_url
        self.page_origin = urlsplit(page_url)
        self.paths = set()

    def handle_starttag(self, tag, attrs):
        for name, value in attrs:
            if name not in ('href', 'src') or not value:
                continue
            asset = urlsplit(urljoin(self.page_url, value))
            if not asset.path.startswith('/build/'):
                continue
            if (asset.scheme, asset.netloc) != (self.page_origin.scheme, self.page_origin.netloc):
                raise ValueError(f'{self.page_origin.path}: built asset has a different origin: {asset.geturl()}')
            self.paths.add(asset.path + (f'?{asset.query}' if asset.query else ''))


def check(origin, host=None):
    opener = build_opener(NoRedirect())
    headers = {'Host': host} if host else {}
    visible_origin = f'{urlsplit(origin).scheme}://{host}' if host else origin

    def fetch(path):
        request = Request(origin + path, headers=headers)
        try:
            with opener.open(request, timeout=15) as response:
                if response.status != 200:
                    raise ValueError(f'{path}: expected HTTP 200, got {response.status}')
                return response.headers.get_content_type(), response.read()
        except HTTPError as error:
            raise ValueError(f'{path}: expected HTTP 200, got {error.code}') from error

    _, health = fetch('/health')
    if json.loads(health) != {'status': 'ok', 'db': 'connected'}:
        raise ValueError('/health: expected a connected database')
    print('HTTP 200 /health, database connected')

    _, manifest = fetch('/build/manifest.json')
    entries = json.loads(manifest)
    if not isinstance(entries, dict) or not entries:
        raise ValueError('/build/manifest.json: expected a nonempty Vite manifest')

    paths = set()
    for page in ('/', '/products', '/products/test-stock-001'):
        content_type, html = fetch(page)
        if content_type != 'text/html':
            raise ValueError(f'{page}: expected an HTML storefront page, got {content_type}')
        if page != '/' and 'TEST — Stocked Sample'.encode() not in html:
            raise ValueError(f'{page}: expected to see the seeded TEST-STOCK-001 product')

        links = AssetLinks(visible_origin + page)
        links.feed(html.decode())
        suffixes = {urlsplit(path).path.rpartition('.')[2] for path in links.paths}
        if 'css' not in suffixes or not suffixes.intersection({'js', 'mjs'}):
            raise ValueError(f'{page}: expected references to built CSS and JavaScript')
        paths.update(links.paths)
        print(f'HTTP 200 {page}')

    for path in sorted(paths):
        content_type, asset = fetch(path)
        extension = urlsplit(path).path.rpartition('.')[2]
        if not asset or content_type == 'text/html':
            raise ValueError(f'{path}: expected a built asset, got {content_type} ({len(asset)} bytes)')
        if extension == 'css' and content_type != 'text/css':
            raise ValueError(f'{path}: expected CSS, got {content_type}')
        if extension in {'js', 'mjs'} and content_type not in {'text/javascript', 'application/javascript'}:
            raise ValueError(f'{path}: expected JavaScript, got {content_type}')
        print(f'HTTP 200 {path}')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('origin', help='candidate base URL, including scheme and optional port')
    parser.add_argument('--host', help='channel hostname when connecting through a forwarded port')
    args = parser.parse_args()
    origin = urlsplit(args.origin)
    if (origin.scheme not in {'http', 'https'} or not origin.hostname or origin.username
            or origin.path not in {'', '/'} or origin.query or origin.fragment):
        parser.error('origin must be an HTTP(S) scheme and authority')

    try:
        check(args.origin.rstrip('/'), args.host)
    except (OSError, ValueError) as error:
        parser.exit(1, f'Storefront check failed: {error}\n')


if __name__ == '__main__':
    main()
