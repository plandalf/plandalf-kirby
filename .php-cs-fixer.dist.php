<?php

return Kirby\PhpCs\Config::create()->setFinder(
	PhpCsFixer\Finder::create()->exclude(['.sandbox', 'vendor'])->in(__DIR__)
);
