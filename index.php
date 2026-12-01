<?php
declare(strict_types=1);

require_once 'vendor/autoload.php';

use Itsnewtjam\Aoc2026\Util\Frame;

$frame = new Frame(1, $argv ?? []);

$frame->display();
