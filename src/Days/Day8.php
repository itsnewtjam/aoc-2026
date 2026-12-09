<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

class Day8 extends AbstractDay {
  public int $day = 8;

  public function part1(string $input): string {
    [$seed, $start, $length] = array_map(
      fn($v) => preg_replace('/.*: /', '', $v),
      explode("\n", $input, 3),
    );
    $start = (int) $start;
    $length = (int) $length;

    // Just build out the string and grab the password
    $gen = $seed;
    $step = 0;
    while (strlen($gen) < $start + $length) {
      $gen = $this->generate($step, $gen);
      $step++;
    }

    return substr($gen, $start - 1, $length);
  }

  public function part2(string $input): string {
    [$seed, $start, $length] = array_map(
      fn($v) => preg_replace('/.*: /', '', $v),
      explode("\n", $input, 3),
    );
    $start = 100000000000000 + (int) $start;
    $length = (int) $length;

    // This is too big just to build, so time for some math.
    // Each step N adds N to the length... aka triangle numbers
    // (1 + 2 + 3, etc)! Can use them to calculate jumps backwards
    // towards the seed.
    $chars = [];
    for ($i = 0; $i < $length; $i++) {
      $index = $start + $i;

      while ($index > strlen($seed)) {
        // 1. For a given character position, find the closest triangular
        //    number (without going over) to the index - the seed. This is
        //    the step that added that character.
        $step = $this->getClosestTriangularRoot($index - strlen($seed));
        // 2. Get the triangle number for that step. Adding the seed length
        //    gives the max index for that step.
        $stepMax = $this->getTriangularNumber($step) + strlen($seed);
        // 3. The max step index - the current index gives the offset from
        //    the start of the step.
        $offset = $stepMax - $index;
        // 4. The next index is N + the offset
        $index = $step + $offset;
      }

      $chars[] = $seed[$index - 1];
    }

    return implode('', $chars);
  }

  private function generate(int $count, string $value): string {
    $slice = substr($value, $count, $count + 1);
    return $value . strrev($slice);
  }

  private function getClosestTriangularRoot(int $value): int {
    $result = (int) ceil((sqrt(8 * $value + 1) - 1) / 2);
    return $result;
  }

  private function getTriangularNumber(int $value): int {
    return $value * ($value + 1) / 2;
  }
}
