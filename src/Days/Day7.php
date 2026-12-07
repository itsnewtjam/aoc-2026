<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

class Day7 extends AbstractDay {
  public int $day = 7;

  public function part1(string $input): string {
    $instructions = [];

    $line = strtok($input, "\r\n");
    while ($line) {
      [$location, $desc] = explode(' is ', $line);
      $instructions[$location] = $this->parseInstruction($desc);

      $line = strtok("\r\n");
    }

    $shovel = $this->processInstruction($instructions, 'SHOVEL');

    return "{$shovel[0]},{$shovel[1]}";
  }

  public function part2(string $input): string {
    throw new \Exception('Not implemented');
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
        $instructions[$inst[3]] = ['loc', $x, $y]; 
        return [$x, $y];

      case 'mid':
        $a = $this->processInstruction($instructions, $inst[1]);
        $b = $this->processInstruction($instructions, $inst[2]);
        $x = intval(abs($a[0] - $b[0]) / 2) + min($a[0], $b[0]);
        $y = intval(abs($a[1] - $b[1]) / 2) + min($a[1], $b[1]);
        $instructions[$inst[3]] = ['loc', $x, $y];
        return [$x, $y];

      case 'loc':
        return [(int) $inst[1], (int) $inst[2]];

      default:
        throw new \Exception("Invalid instruction: {$inst}");
    }
  }
}
