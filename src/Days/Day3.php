<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

class Day3 extends AbstractDay {
  public int $day = 3;

  public function part1(string $input): string {
    // Building a grid from the map
    $map = [];
    $line = strtok($input, "\r\n");
    while ($line) {
      $map[] = str_split($line);

      $line = strtok("\r\n");
    }

    $squares = 0;
    // Loop through each row...
    foreach ($map as $y => $row) {
      // Skip the last row, no room for the bottom of a square
      if ($y === count($map) - 1) continue;

      // Then each column...
      foreach ($row as $x => $char) {
        if ($char === '.' || $x === count($row) - 1) continue;

        // When there's a tree, check to the left for another tree
        for ($i = $x + 1; $i < count($row); $i++) {
          if ($row[$i] === '.') continue;

          // Found a potential corner mate, get the side length and
          // calculate where the bottom row will be (checking for OOB)
          $sideLength = $i - $x;
          $bottomRow = $y + $sideLength;
          if ($bottomRow >= count($map)) continue;

          // If there are trees at the calculated bottom corners, count it!
          if (
            $map[$bottomRow][$x] === '#' &&
            $map[$bottomRow][$i] === '#'
          ) {
            $squares++;
          }
        }
      }
    }

    return (string) $squares;
  }

  public function part2(string $input): string {
    // This is largely similar to part 1, so will only comment the differences

    $map = [];
    $line = strtok($input, "\r\n");
    while ($line) {
      $map[] = str_split($line);

      $line = strtok("\r\n");
    }

    $squares = 0;
    foreach ($map as $y => $row) {
      if ($y === count($map) - 1) continue;

      // So the tilt can be treated as a y offset for the top right corner.
      // Because of this, the maximum tilt that can fit for a given top left
      // corner is the number of remaining rows. So all that's needed is to
      // run the same "find a top right contender" loop repeatedly, accounting
      // for each valid tilt value
      for ($tilt = 0; $tilt < count($map) - $y; $tilt++) {
        // Instead of looking in the current row for the top right
        // contender, adjust the search row with the tilt value
        $tiltRow = $map[$y + $tilt];

        foreach ($row as $x => $char) {
          if ($char === '.' || $x === count($row) - 1) continue;

          for ($i = $x + 1; $i < count($row); $i++) {
            if ($tiltRow[$i] === '.') continue;

            $sideLength = $i - $x;
            // Basically the same idea as calculating the bottom row,
            // except need to consider the coordinates of each corner
            // to check each for any OOB
            $bottomRightXY = [
              $i - $tilt,
              $y + $sideLength + $tilt,
            ];
            $bottomLeftXY = [
              $x - $tilt,
              $y + $sideLength,
            ];
            if (
              $bottomRightXY[1] >= count($map) ||
              $bottomLeftXY[0] < 0 ||
              $bottomLeftXY[1] >= count($map)
            ) continue;

            // If both bottom corners are trees, count it!
            if (
              $map[$bottomLeftXY[1]][$bottomLeftXY[0]] === '#' &&
              $map[$bottomRightXY[1]][$bottomRightXY[0]] === '#'
            ) {
              $squares++;
            }
          }
        }
      }
    }

    return (string) $squares;
  }
}
