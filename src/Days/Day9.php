<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

class Day9 extends AbstractDay {
  public int $day = 9;

  public function part1(string $input): string {
    $board = [];
    $line = strtok($input, "\r\n");
    while ($line) {
      $board[] = str_split($line);

      $line = strtok("\r\n");
    }

    $board = $this->findGivens($board);

    $total = 0;
    foreach ($board as $y => $row) {
      foreach ($row as $x => $char) {
        if (!in_array($char, ['|', '-', 'F', '7', 'L', 'J'])) continue;
        $total += $this->calculatePrintTime($board, $x, $y);
      }
    }

    return "{$total}";
  }

  public function part2(string $input): string {
    throw new \Exception('Not implemented');
  }

  private function findGivens(array $grid): array {
    $needsChecked = true;
    while ($needsChecked) {
      $needsChecked = false;

      foreach ($grid as $y => $row) {
        foreach ($row as $x => $char) {
          if ($char !== '.') continue;

          $trace = $this->getTrace($grid, $x, $y);
          if ($trace !== null) {
            $grid[$y][$x] = $trace;
            $needsChecked = true;
          }
        }
      }
    }

    return $grid;
  }

  private function getTrace(array $grid, int $x, int $y): ?string {
    $top = $grid[$y - 1][$x] ?? '#';
    $bottom = $grid[$y + 1][$x] ?? '#';
    $left = $grid[$y][$x - 1] ?? '#';
    $right = $grid[$y][$x + 1] ?? '#';
    $sides = [$top, $bottom, $left, $right];

    $edges = 0b0000;
    $connections = 0b0000;
    foreach ($sides as $i => $side) {
      if ($this->tileHasEdge($side, $i)) {
        $edges |= (0b1000 >> $i);
      }
      if ($this->tileHasConnection($side, $i)) {
        $connections |= (0b1000 >> $i);
      }
    }

    $traces = [
      '|' => 0b00111100,
      '-' => 0b11000011,
      'F' => 0b10100101,
      '7' => 0b10010110,
      'L' => 0b01101001,
      'J' => 0b01011010,
    ];

    foreach ($traces as $trace => $id) {
      if (
        (($id >> 4) & 0b1111) === $edges
        || ($id & 0b1111) === $connections
      ) {
        return (string) $trace;
      }
    }

    return null;
  }

  private function tileHasEdge(string $tile, int $dir): bool {
    $edgesByTile = [
      '.' => 0b0000,
      '#' => 0b1111,
      '|' => 0b0011,
      '-' => 0b1100,
      'F' => 0b1010,
      '7' => 0b1001,
      'L' => 0b0110,
      'J' => 0b0101,
    ];

    $edges = $edgesByTile[$tile];
    switch ($dir) {
      case 0:
        return ($edges & 0b0100) > 0;
      case 1:
        return ($edges & 0b1000) > 0;
      case 2:
        return ($edges & 0b0001) > 0;
      case 3:
        return ($edges & 0b0010) > 0;
      default:
        return false;
    }
  }

  private function tileHasConnection(string $tile, int $dir): bool {
    $edgesByTile = [
      '.' => 0b0000,
      '#' => 0b0000,
      '|' => 0b1100,
      '-' => 0b0011,
      'F' => 0b0101,
      '7' => 0b0110,
      'L' => 0b1001,
      'J' => 0b1010,
    ];

    $edges = $edgesByTile[$tile];
    switch ($dir) {
      case 0:
        return ($edges & 0b0100) > 0;
      case 1:
        return ($edges & 0b1000) > 0;
      case 2:
        return ($edges & 0b0001) > 0;
      case 3:
        return ($edges & 0b0010) > 0;
      default:
        return false;
    }
  }

  private function calculatePrintTime(array $grid, int $x, int $y): int {
    $timesByTrace = [
      '|' => 2,
      '-' => 3,
      'F' => 5,
      '7' => 7,
      'L' => 11,
      'J' => 13,
    ];

    $traceTime = $timesByTrace[$grid[$y][$x]];

    return $traceTime * (1 + $y + 1000 * $x);
  }
}
