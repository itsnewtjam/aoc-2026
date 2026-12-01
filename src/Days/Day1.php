<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

use Itsnewtjam\Aoc2026\Days\AbstractDay;

class Day1 extends AbstractDay {
  public int $day = 1;

  public function part1(string $input): string {
    $map = $this->countIds($input);

    // Since asort sorts ascending, grab the last 3 IDs
    $most = array_keys(array_slice($map, -3, 3, true));

    // Multiply the IDs, and done!
    return (string) (array_product($most));
  }

  public function part2(string $input): string {
    $map = $this->countIds($input);

    // Exact same as part 1 except grabbing the first 3 IDs
    $most = array_keys(array_slice($map, 0, 3, true));

    return (string) (array_product($most));
  }

  private function countIds(string $input): array {
    $map = [];
    $line = strtok($input, "\r\n");
    // Just maintaining a seen count for each ID
    // as [ID => frequency]
    while ($line) {
      if (isset($map[$line])) {
        $map[$line] = $map[$line] + 1;
      } else {
        $map[$line] = 1;
      }

      $line = strtok("\r\n");
    }

    // Sort the IDs
    asort($map);
    return $map;
  }
}
