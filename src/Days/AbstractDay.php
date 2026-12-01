<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

use Itsnewtjam\Aoc2026\Util\Frame;

abstract class AbstractDay {
  public Frame $frame;
  public int $day;

  public function __construct(Frame $frame) {
    $this->frame = $frame;
  }

  abstract public function part1(string $input): string;
  abstract public function part2(string $input): string;

  public function render(): void {
    echo "PART 1";
    $this->newline();
    echo $this->part1($this->frame->getInput($this->day, 1));
    $this->newline();
    echo "PART 2";
    $this->newline();
    echo $this->part2($this->frame->getInput($this->day, 2));
  }

  public function newline(): void {
    if ($this->frame->cli) {
      echo "\n";
    } else {
      echo '<br>';
    }
  }
}
