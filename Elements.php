<?php

namespace Plandalf\Checkout;

final class Elements
{
	private static function attributes(array $values): string
	{
		$html = '';
		foreach ($values as $name => $value) {
			if ($value !== '') {
				$html .= ' ' . $name . '="' . self::escape($value) . '"';
			}
		}
		return $html;
	}

	private static function escape(string $value): string
	{
		return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}

	public static function inject(string $html, array $options, string|null $nonce = null): string
	{
		$host = $options['host'] ?? 'admin.plandalf.dev';
		if (!is_string($host) || strlen($host) > 253 ||
			!preg_match('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+plandalf\.dev\z/i', $host)) {
			return $html;
		}
		if (($options['sitewide'] ?? false) !== true &&
			!preg_match('/<(?:button|div)\b[^>]*\sdata-plandalf-(?:present|mount|promo)=/i', $html)) {
			return $html;
		}

		$url = 'https://' . $host . '/js/plandalf-sdk.js';
		if (preg_match('~<script\b[^>]*\ssrc\s*=\s*["\x27]?' . preg_quote($url, '~') . '["\x27\s>]~i', $html)) {
			return $html;
		}
		$script = '<script async' . self::attributes(['src' => $url, 'nonce' => $nonce ?? '']) . '></script>';
		$end = strripos($html, '</body>');
		return substr_replace($html, $script, $end === false ? strlen($html) : $end, 0);
	}

	public static function render(string $type, array $fields, string $default = 'live'): string
	{
		$get = static fn ($key) => is_string($fields[$key] ?? null) ? trim($fields[$key]) : '';
		$slug = $get('slug');
		if ($slug === '') {
			return '';
		}

		$frame = $get('frame');
		if ($type === 'timer') {
			return '<div' . self::attributes([
				'data-plandalf-promo' => $slug,
				'data-plandalf-frame' => in_array($frame, ['inline', 'bar', 'banner'], true) ? $frame : 'inline'
			]) . '></div>';
		}

		$mode = $get('mode');
		if (!in_array($mode, ['live', 'test'], true)) {
			$mode = $default === 'test' ? 'test' : 'live';
		}
		if ($type === 'inline') {
			return '<div' . self::attributes([
				'data-plandalf-mount' => $slug,
				'data-plandalf-mode' => $mode
			]) . '></div>';
		}

		return '<button type="button"' . self::attributes([
			'class' => $get('class') ?: 'button',
			'data-plandalf-present' => $slug,
			'data-plandalf-mode' => $mode,
			'data-plandalf-frame' => in_array($frame, ['modal', 'slideout', 'bottom', 'fullscreen'], true) ? $frame : 'modal',
			'data-plandalf-size' => $get('size'),
			'data-plandalf-apply-promo' => $get('timer')
		]) . '>' . self::escape($get('label') ?: 'Buy now') . '</button>';
	}
}
