<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Util;

class Gaussian {
  private array $variables = [];
  private array $matrix = [];

  public function __construct(array $variables) {
    $this->variables = $variables;
  }

  public function setVariables(array $variables): self {
    $this->variables = $variables;
    $this->matrix = [];
    return $this;
  }

  public function addEquation(array $terms, int $result): self {
    $coefficients = array_fill(0, count($this->variables), 0);
    foreach ($this->variables as $i => $var) {
      if (array_key_exists($var, $terms)) {
        $coefficients[$i] = $terms[$var];
      }
    }

    $this->matrix[] = [...$coefficients, $result];
    return $this;
  }

  public function addEquationsBulk(array $equations): self {
    foreach ($equations as $e) {
      [$terms, $result] = $e;
      $this->addEquation($terms, $result);
    }

    return $this;
  }

  public function solve(): array {
    $matrix = $this->matrix;

    $pivotRow = 0;
    $pivotColumns = [];
    for ($pivot = 0; $pivot < count($this->variables); $pivot++) {
      if ($pivotRow >= count($matrix)) break;
      $bestRow = $pivotRow;

      for ($i = $pivotRow + 1; $i < count($matrix); $i++) {
        if (abs($matrix[$i][$pivot]) > abs($matrix[$bestRow][$pivot])) {
          $bestRow = $i;
        }
      }

      if ($matrix[$bestRow][$pivot] == 0) {
        continue;
      }

      if ($bestRow !== $pivotRow) {
        [$matrix[$pivotRow], $matrix[$bestRow]] = [$matrix[$bestRow], $matrix[$pivotRow]];
      }

      for ($row = $pivotRow + 1; $row < count($matrix); $row++) {
        $factor = $matrix[$row][$pivot] / $matrix[$pivotRow][$pivot];

        for ($col = $pivot; $col < count($matrix[$row]); $col++) {
          $matrix[$row][$col] -= $factor * $matrix[$pivotRow][$col];
        }
      }

      $pivotColumns[] = $pivot;
      $pivotRow++;
    }

    $solutions = array_fill(0, count($this->variables), 0);
    for ($row = count($pivotColumns) - 1; $row >= 0; $row--) {
      $pivotCol = $pivotColumns[$row];
      $value = array_last($matrix[$row]);

      for ($col = $pivotCol + 1; $col < count($this->variables); $col++) {
        $value -= $matrix[$row][$col] * $solutions[$col];
      }

      $solutions[$pivotCol] = $value / $matrix[$row][$pivotCol];
    }

    return array_combine($this->variables, $solutions);
  }
}
