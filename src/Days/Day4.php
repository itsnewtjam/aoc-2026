<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Days;

class Day4 extends AbstractDay {
  public int $day = 4;

  public function part1(string $input): string {
    $total = 0;

    $line = strtok($input, "\r\n");
    while ($line) {
      // The plan is to start with the minimum instruction length and compare
      // that to each segment of the line. For example, for the line x?y??z?x
      // the minimum length is 3 (aka the number of unique defined characters)
      $length = max(1, strlen(str_replace('?', '', count_chars($line, 3))));
      while ($length < strlen($line)) {
        // The pattern to test is the first $length characters of the line
        $pattern = substr($line, 0, $length);

        // So the line is split into segments of the same length and compared:
        //
        // x?y | x?y | x? <-- trim to match length of last segment if needed
        // x?y | ??z | ?x
        //
        // In each segment, each character is compared:
        // - If they are the same, that's valid so move to next character
        // - If neither are ?, the instruction is too short. Increase length 
        //   and restart
        // - If the character in the pattern is ?, update it to match the
        //   character in the line
        $segments = str_split($line, $length);
        foreach ($segments as $segment) {
          for ($i = 0; $i < strlen($segment); $i++) {
            if ($segment[$i] === $pattern[$i]) {
              continue;
            }

            if ($segment[$i] !== '?' && $pattern[$i] !== '?') {
              $length++;
              continue 3;
            }

            if ($pattern[$i] === '?') {
              $pattern[$i] = $segment[$i];
            }
          }
        }

        // If this point is reached, the current pattern worked for all
        // segments! Break out to stop searching and count it
        break;
      }

      $total += $length;

      $line = strtok("\r\n");
    }

    return (string) $total;
  }

  public function part2(string $input): string {
    // The logic for part 2 is unchanged from part one,
    // so just strip the new lines and pipe it to part 1 :)
    $barcode = str_replace("\n", '', $input);

    return $this->part1($barcode);
  }
}
