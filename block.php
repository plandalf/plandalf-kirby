<?= Plandalf\Checkout\Elements::render(
	substr($block->type(), strlen('plandalf-')),
	$block->content()->toArray(),
	option('plandalf.checkout.mode')
);
