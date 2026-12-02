<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

class Day2 extends AbstractDay {
  public int $day = 2;

  public function part1(string $input): string {
    $waypoints = ['r', 'o', 'y', 'g', 'b', 'v'];
    $pos = 0;
    $moves = 0;

    for ($i = 0; $i < strlen($input); $i++) {
      $inst = $input[$i];
      if (!in_array($inst, $waypoints)) continue;

      // Get the distance between the indices, and translate
      // that into step count (array loops)
      $dist = (int) array_search($inst, $waypoints) - $pos;
      $steps = ($dist + count($waypoints)) % count($waypoints);
      if ($steps === 0) $steps = count($waypoints);

      $moves += $steps;
      $pos = ($pos + $steps) % count($waypoints);
    }

    return (string) $moves;
  }

  public function part2(string $input): string {
    $waypoints = ['r', 'o', 'y', 'g', 'b', 'v'];

    // Get a list of waypoints existing in the input
    $present = $this->getPresentWaypoints($waypoints, $input);

    // Setup a map of [
    //   waypoint => [
    //     times we see it, 
    //     distance from previous waypoint,
    //   ]
    // ]
    $curr = array_shift($present);
    $currDist = (int) array_search($curr, $waypoints);
    if ($currDist === 0) $currDist = count($waypoints);
    $newSeq = [$curr => ['count' => 0, 'dist' => $currDist]];

    while (count($present) > 0) {
      // Get the index of the current waypoint
      $index = (int) array_search($curr, $waypoints);

      // Loop through other waypoints to find the
      // furthest waypoint that is:
      // 1. Present in the input
      // 2. Not already in the new sequence
      for ($i = count($waypoints) - 1; $i > 0; $i--) {
        $index = ($index - 1 + count($waypoints)) % count($waypoints);

        if (in_array($waypoints[$index], $present)) {
          $newSeq[$waypoints[$index]] = [
            'count' => 0,
            'dist' => $i,
          ];
          break;
        }
      }

      // Update the current waypoint to the found furthest,
      // and remove it from the $present list to indicate it's
      // been included in the new sequence
      $curr = $waypoints[$index];
      $present = array_filter($present, fn($v) => $v !== $waypoints[$index]);
    }

    // Run through the input and count waypoint occurrances
    for ($i = 0; $i < strlen($input); $i++) {
      $inst = $input[$i];
      if (!in_array($inst, $waypoints)) continue;
    
      $newSeq[$inst]['count'] = $newSeq[$inst]['count'] + 1;
    }

    // Now the math is simply sum d + (n - 1) * w for each waypoint
    // d: distance from previous waypoint
    // (n - 1): times the waypoint is seen minus one, ie how many repeated hops
    // w: number of waypoints, or the length of a full loop
    return (string) array_reduce($newSeq, function($acc, $waypoint) use ($waypoints) {
      return $acc += $waypoint['dist'] + (($waypoint['count'] - 1) * count($waypoints));
    }, 0);
  }

  private function getPresentWaypoints(array $waypoints, string $input): array {
    $present = [];

    foreach ($waypoints as $waypoint) {
      if (str_contains($input, $waypoint)) {
        $present[] = $waypoint;
      }
    }

    return $present;
  }
}
