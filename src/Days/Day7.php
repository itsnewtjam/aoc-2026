<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

use Itsnewtjam\Aoc2026\Util\Gaussian;
use Itsnewtjam\Aoc2026\Util\Set;

class Day7 extends AbstractDay {
  public int $day = 7;

  public function part1(string $input): string {
    $instructions = [];

    // Parsing out the instructions to a unified format
    // [$opcode, ...$args]
    // With options being:
    //   - A is x,y from B
    //       ['rel', x, y, B]
    //   - A is between B and C
    //       ['mid', B, C]
    //   - A is at x,y
    //       ['loc', x, y]
    $line = strtok($input, "\r\n");
    while ($line) {
      [$location, $desc] = explode(' is ', $line);
      $instructions[$location] = $this->parseInstruction($desc);

      $line = strtok("\r\n");
    }

    // Grab the SHOVEL instruction and process recursively to get the coords
    $shovel = $this->processInstruction($instructions, 'SHOVEL');

    return "{$shovel[0]},{$shovel[1]}";
  }

  public function part2(string $input): string {
    $instructions = [];

    // I just don't enjoy gaussian problems... :S
    // I could just use a library like most do but I try to avoid
    // that, so there's a Gaussian helper class at src/Util/Gaussian.php
    $line = strtok($input, "\r\n");
    while ($line) {
      [$location, $desc] = explode(' is ', $line);
      // not keyed by location this time, some have multiple definitions
      $instructions[] = [$location, $this->parseInstruction($desc)];

      $line = strtok("\r\n");
    }

    // No need to process instructions that aren't relevant, so follow
    // the chain from X and get all instructions referenced, tracking
    // all locations (variables) needed to calculate X
    $locations = new Set();
    $queue = ['X'];
    $xEquations = [];
    $yEquations = [];
    while (count($queue) > 0) {
      $curr = array_shift($queue);

      if ($locations->has($curr)) continue;
      $locations->add($curr);

      $references = array_filter(
        $instructions,
        function ($v) use ($curr) {
          if ($v[0] === $curr) return true;
          if (in_array($curr, $v[1])) return true;
        },
      );

      foreach ($references as $ref) {
        [$loc, $inst] = $ref;
        array_push($queue, $loc);

        // Building equation matrices with the different instruction types
        // Two matrices to calculate the two coordinate values
        switch ($inst[0]) {
          case 'rel':
            array_push($queue, $inst[3]);
            $xEquations[] = [[$loc => 1, $inst[3] => -1], (int) $inst[1]];
            $yEquations[] = [[$loc => 1, $inst[3] => -1], (int) $inst[2]];
            break;
          case 'mid':
            array_push($queue, $inst[1], $inst[2]);
            $eq = [[$loc => -2, $inst[1] => 1, $inst[2] => 1], 0];
            $xEquations[] = $eq;
            $yEquations[] = $eq;
            break;
          case 'loc':
            $xEquations[] = [[$loc => 1], (int) $inst[1]];
            $yEquations[] = [[$loc => 1], (int) $inst[2]];
            break;
          default:
            throw new \Exception("Invalid instruction: {$inst}");
        }
      }
    }

    // Gaussian time... yay
    $sysX = new Gaussian($locations->values());
    $sysX->addEquationsBulk($xEquations);
    $sysY = new Gaussian($locations->values());
    $sysY->addEquationsBulk($yEquations);

    $xSolutions = $sysX->solve();
    $ySolutions = $sysY->solve();

    return "{$xSolutions['X']},{$ySolutions['X']}";
  }

  private function parseInstruction(string $desc): array {
    switch (substr($desc, 0, 1)) {
      case '+':
      case '-':
        preg_match('/([+-]\d+),([+-]\d+) from ([A-Z]+)/', $desc, $matches);
        return ['rel', $matches[1], $matches[2], $matches[3]];
      case 'b':
        preg_match('/between ([A-Z]+) and ([A-Z]+)/', $desc, $matches);
        return ['mid', $matches[1], $matches[2]];
      case 'a':
        preg_match('/at (\d+),(\d+)/', $desc, $matches);
        return ['loc', $matches[1], $matches[2]];
      default:
        throw new \Exception("Invalid description: {$desc}");
    }
  }

  private function processInstruction(array $instructions, string $location): array {
    $inst = $instructions[$location];

    switch ($inst[0]) {
      case 'rel':
        $target = $this->processInstruction($instructions, $inst[3]);
        $x = $target[0] + (int) $inst[1];
        $y = $target[1] + (int) $inst[2];
        $instructions[$location] = ['loc', $x, $y]; 
        return [$x, $y];

      case 'mid':
        $a = $this->processInstruction($instructions, $inst[1]);
        $b = $this->processInstruction($instructions, $inst[2]);
        $x = intval(abs($a[0] - $b[0]) / 2) + min($a[0], $b[0]);
        $y = intval(abs($a[1] - $b[1]) / 2) + min($a[1], $b[1]);
        $instructions[$location] = ['loc', $x, $y];
        return [$x, $y];

      case 'loc':
        return [(int) $inst[1], (int) $inst[2]];

      default:
        throw new \Exception("Invalid instruction: {$inst}");
    }
  }
}
