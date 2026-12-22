<?php

require __DIR__ . '/kirby/bootstrap.php';
$cms = new Kirby\Cms\App();
echo $cms->render();
