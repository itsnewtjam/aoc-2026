<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

use Itsnewtjam\Aoc2026\Util\Set;

class Day5 extends AbstractDay {
  public int $day = 5;

  public function part1(string $input): string {
    // Parse out the buttons and use a set to track reachable numbers
    $buttons = $this->extractButtons($input);
    $reachables = new Set(0);

    foreach ($buttons as $b1) {
      // Single press for each button
      $reachables->add($this->pushButtons([$b1]));

      foreach ($buttons as $b2) {
        // 2 press sequence starting with each button
        $reachables->add($this->pushButtons([$b1, $b2]));

        foreach ($buttons as $b3) {
          // 3 press sequence starting with each button
          $reachables->add($this->pushButtons([$b1, $b2, $b3]));
        }
      }
    }

    return (string) array_sum($reachables->values());
  }

  public function part2(string $input): string {
    $buttons = $this->extractButtons($input);
    $reachables = new Set(0);

    // Part 1 was pretty straightforward, no button implementation 
    // details are changed here. Since it doesn't matter how you get to
    // a value, just testing an additional button press from every
    // reachable value. $queue will always contain the reachable
    // values that haven't been extended from yet

    $queue = [];

    // Start with the single press values
    foreach ($buttons as $btn) {
      $value = $this->pushButtons([$btn]);
      $reachables->add($value);
      $queue[] = $value;
    }

    while (count($queue) > 0) {
      $nextQueue = [];

      // Test each possible next button press, starting from the
      // previously seen value instead of zero
      foreach ($queue as $start) {
        foreach ($buttons as $btn) {
          $value = $this->pushButtons([$btn], $start);

          // If the new value is more than 4 digits or has 
          // been seen before, move on
          if ($value > 9999 || $reachables->has($value)) continue;

          $reachables->add($value);
          // Add the new value to the next version of the queue
          $nextQueue[] = $value;
        }
      }

      $queue = $nextQueue;
    }

    return (string) array_sum($reachables->values());
  }

  // Pull the string list of buttons into an array of [opcode, arg1?, arg2?]
  private function extractButtons(string $input): array {
    $buttons = [];
    $btn = strtok($input, "[] \r\n");
    while ($btn) {
      $buttons[] = match (true) {
        $btn === 'bksp' => ['bsp'],
        $btn === 'oct' => ['oct'],
        str_starts_with($btn, '/') => ['div', (int) substr($btn, 1)],
        str_starts_with($btn, '*') => ['mul', (int) substr($btn, 1)],
        str_contains($btn, '->') => ['rep', ...array_map('intval', explode('->', $btn))],
        default => ['app', (int) $btn],
      };

      $btn = strtok("[] \r\n");
    }

    return $buttons;
  }

  private function pushButtons(array $buttons, int $start = 0): int {
    $value = $start;

    foreach ($buttons as $btn) {
      switch ($btn[0]) {
        case 'app':
          $value = (int) "{$value}{$btn[1]}";
          break;
        case 'mul':
          $value *= $btn[1];
          break;
        case 'div':
          $value = (int) floor($value / $btn[1]);
          break;
        case 'rep':
          $value = (int) str_replace("{$btn[1]}", "{$btn[2]}", "{$value}");
          break;
        case 'oct':
          $value = (int) decoct($value);
          break;
        case 'bsp':
          $value = (int) substr("{$value}", 0, -1);
          break;
      }
    }

    return $value;
  }
}
