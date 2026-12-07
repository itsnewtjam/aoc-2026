<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

use Itsnewtjam\Aoc2026\Util\Set;

class Day6 extends AbstractDay {
  public int $day = 6;

  public function part1(string $input): string {
    // Work through the connections to build the full grid
    // (see placeGrid() below)
    $grid = $this->placeGrid($input);

    // Then just grab the center ID
    $midpoint = count($grid) / 2;
    return (string) $grid[$midpoint][$midpoint];
  }

  public function part2(string $input): string {
    $grid = $this->placeGrid($input);

    // Get the local coords for 1 and 2
    $pos1 = [];
    $pos2 = [];
    foreach ($grid as $y => $row) {
      foreach ($row as $x => $id) {
        if ($id === 1) {
          $pos1 = [$x, $y];
        }

        if ($id === 2) {
          $pos2 = [$x, $y];
        }

        if (!empty($pos1) && !empty($pos2)) break 2;
      }
    }

    // Flip the X axis if 1 and 2 aren't properly oriented
    if ($pos1[0] - $pos2[0] !== 18) {
      foreach ($grid as $y => $row) {
        $grid[$y] = array_reverse($row);
      }
    }

    // Flip the Y axis if 1 and 2 aren't properly oriented
    if ($pos1[1] - $pos2[1] !== -29) {
      $grid = array_reverse($grid);
    }

    // Get the new local coords for 1 and 2026
    $pos1 = [];
    $pos2026 = [];
    foreach ($grid as $y => $row) {
      foreach ($row as $x => $id) {
        if ($id === 1) {
          $pos1 = [$x, $y];
        }

        if ($id === 2026) {
          $pos2026 = [$x, $y];
        }

        if (!empty($pos1) && !empty($pos2026)) break 2;
      }
    }

    // Use the offset for 1's true position to calculate 2026's
    $offsetX = 47 - $pos1[0];
    $offsetY = 30 - $pos1[1];
    $x2026 = $pos2026[0] + $offsetX;
    $y2026 = $pos2026[1] + $offsetY;

    return "{$x2026},{$y2026}";
  }

  private function placeGrid(string $input): array {
    $connections = [];

    // Build an array of [id => [...neighbors]]
    $line = strtok($input, "\r\n");
    while ($line) {
      [$id, $neighbors] = explode('-', $line);
      $neighbors = explode(',', $neighbors);

      if (!isset($connections[$id])) {
        $connections[$id] = new Set();
      }
      foreach ($neighbors as $n) {
        $connections[$id]->add($n);
        if (!isset($connections[$n])) {
          $connections[$n] = new Set();
        }
        $connections[$n]->add($id);
      }

      $line = strtok("\r\n");
    }

    // Initialize an empty grid for the IDs and start by placing
    // one of the corners and its neighbors
    $sideLength = (int) sqrt(count($connections));
    $corner = array_find_key($connections, fn($v) => count($v->values()) === 2);
    $grid = array_fill(0, $sideLength, []);
    $grid[0][0] = $corner;
    $grid[0][1] = $connections[$corner]->values()[0];
    $grid[1][0] = $connections[$corner]->values()[1];

    // Now work through the grid using the surrounding already placed
    // IDs to place the rest of them
    $placed = [$corner, $grid[0][1], $grid[1][0]];
    for ($y = 0; $y < $sideLength; $y++) {
      $isYEdge = $y === 0 || $y === $sideLength - 1;

      for ($x = 0; $x < $sideLength; $x++) {
        // This position was already filled
        if (isset($grid[$y][$x])) continue;

        // If a new row was started, grab the start of the previous
        // row and find its remaining unplaced neighbor (the others will
        // have already been placed)
        if ($x === 0) {
          $prev = $grid[$y - 1][0];
          foreach ($connections[$prev]->values() as $c) {
            if (in_array($c, $placed)) continue;

            $grid[$y][$x] = $c;
            $placed[] = $c;
            break;
          }

          continue;
        }

        // Find the neighbor that goes to the right of the last placed ID
        $prev = $grid[$y][$x - 1];
        foreach ($connections[$prev]->values() as $c) {
          // Already placed, skip
          if (in_array($c, $placed)) continue;

          // If this position is on the top or bottom, the next
          // ID can't be an interior one
          if ($isYEdge && count($connections[$c]->values()) === 4) continue;
          
          // The neighbor must also be a neighbor of the ID above this position
          if ($y > 0 && !$connections[$c]->has($grid[$y - 1][$x])) continue;

          $grid[$y][$x] = $c;
          $placed[] = $c;
          break;
        }
      }
    }

    return $grid;
  }
}
