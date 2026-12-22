<?php

use Plandalf\Checkout\Elements;

require __DIR__ . '/../Elements.php';

function check(bool $ok, string $message): void
{
	if (!$ok) {
		throw new RuntimeException($message);
	}
}

foreach (['buy', 'inline', 'timer'] as $type) {
	check(Elements::render($type, []) === '', 'missing slug');
	$html = Elements::render($type, array_fill_keys(
		['slug', 'label', 'timer', 'size', 'class', 'frame', 'mode'],
		'"><b>&'
	));
	check(!str_contains($html, '<b>') && str_contains($html, '&quot;&gt;&lt;b&gt;&amp;'), 'escaping');
	check(str_contains($html, $type === 'timer' ? 'frame="inline"' : 'mode="live"'), 'fallback');
}
$button = Elements::render('buy', ['slug' => 'x', 'mode' => 'live'], 'test');
check($button === '<button type="button" class="button" data-plandalf-present="x" data-plandalf-mode="live" data-plandalf-frame="modal">Buy now</button>', 'defaults');
foreach (['plandalf.dev', 'evilplandalf.dev', 'a.plandalf.dev.evil', 'a.plandalf.dev:80', '-a.plandalf.dev', 'bad/.plandalf.dev', 'a..plandalf.dev', 'a"b.plandalf.dev'] as $host) {
	check(Elements::inject($button, compact('host')) === $button, $host);
}
check(Elements::inject('<body></body>', []) === '<body></body>', 'empty');
$html = Elements::inject('<body></body>', ['sitewide' => true], 'abc');
check($html === '<body><script async src="https://admin.plandalf.dev/js/plandalf-sdk.js" nonce="abc"></script></body>', 'sitewide');
check(Elements::inject($html . $button, []) === $html . $button, 'duplicate');
echo "Renderer checks passed\n";
