<?php

use Kirby\Cms\App;
use Kirby\Cms\Fieldsets;
use Plandalf\Checkout\Elements;

require_once __DIR__ . '/Elements.php';

$fields = require __DIR__ . '/fields.php';
$plugin = [
	'options' => ['host' => 'admin.plandalf.dev', 'mode' => 'live', 'sitewide' => false],
	'hooks' => [
		'system.loadPlugins:after' => function () use ($fields) {
			if ($this->option('blocks.fieldsets') === null) {
				$defaults = defined(Fieldsets::class . '::DEFAULT') ? Fieldsets::DEFAULT :
					['code', 'gallery', 'heading', 'image', 'line', 'list', 'markdown', 'quote', 'table', 'text', 'video'];
				$this->extend(['options' => ['blocks.fieldsets' => array_merge($defaults, array_keys($fields))]]);
			}
		},
		'page.render:after' => function ($html, $contentType) {
			if ($contentType !== 'html') {
				return $html;
			}
			// A request nonce must never be reused from the page cache.
			$nonce = $this->cache('pages') instanceof \Kirby\Cache\NullCache ? $this->nonce() : null;
			return Elements::inject($html, $this->option('plandalf.checkout'), $nonce);
		}
	]
];

foreach ($fields as $name => $blueprint) {
	$type = substr($name, strlen('plandalf-'));
	$plugin['blueprints']['blocks/' . $name] = $blueprint;
	$plugin['snippets']['blocks/' . $name] = __DIR__ . '/block.php';
	$plugin['tags'][$name] = [
		'attr' => array_diff(array_keys($blueprint['fields']), ['slug']),
		'html' => static fn ($tag) => Elements::render(
			$type,
			['slug' => $tag->value] + $tag->attrs,
			option('plandalf.checkout.mode')
		)
	];
}

App::plugin('plandalf/checkout', $plugin);
