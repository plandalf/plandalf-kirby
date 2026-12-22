<?php

$slug = ['type' => 'text', 'label' => 'Checkout slug', 'required' => true];
$timer = ['type' => 'text', 'label' => 'Deadline timer slug',
	'help' => "Set the Plandalf host to your shop's own host for Deadline timers."];
$mode = ['type' => 'select', 'label' => 'Mode', 'placeholder' => 'Site default',
	'options' => ['live' => 'Live', 'test' => 'Test']];
$frame = ['type' => 'select', 'label' => 'Frame', 'empty' => false];

return [
	'plandalf-buy' => [
		'name' => 'Plandalf Buy button', 'icon' => 'cart',
		'fields' => [
			'slug' => $slug,
			'label' => ['type' => 'text', 'label' => 'Button text', 'default' => 'Buy now'],
			'mode' => $mode,
			'frame' => $frame + ['default' => 'modal', 'options' => [
				'modal' => 'Modal', 'slideout' => 'Slideout', 'bottom' => 'Bottom', 'fullscreen' => 'Fullscreen'
			]],
			'size' => ['type' => 'text', 'label' => 'Size'],
			'timer' => $timer,
			'class' => ['type' => 'text', 'label' => 'CSS class', 'default' => 'button']
		]
	],
	'plandalf-inline' => [
		'name' => 'Plandalf inline Checkout', 'icon' => 'credit-card',
		'fields' => ['slug' => $slug, 'mode' => $mode]
	],
	'plandalf-timer' => [
		'name' => 'Plandalf Deadline timer', 'icon' => 'clock',
		'fields' => [
			'slug' => $timer + ['required' => true],
			'frame' => $frame + ['default' => 'inline', 'options' => [
				'inline' => 'Inline', 'bar' => 'Bar', 'banner' => 'Banner'
			]]
		]
	]
];
