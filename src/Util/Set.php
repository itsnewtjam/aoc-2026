<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Util;

class Set {
  private array $values = [];

  public function __construct(mixed ...$args) {
    if (count($args) === 1 && is_array($args[0])) {
      foreach ($args[0] as $v) {
        $this->add($v);
      }
      return;
    }

    foreach ($args as $v) {
      $this->add($v);
    }
  }

  public function add(mixed $value): self {
    $this->values[$value] = true;
    return $this;
  }

  public function delete(mixed $value): bool {
    if (isset($this->values[$value])) {
      unset($this->values[$value]);
      return true;
    }

    return false;
  }

  public function clear(): self {
    $this->values = [];
    return $this;
  }

  public function has(mixed $value): bool {
    return $this->values[$value] ?? false;
  }

  public function values(): array {
    return array_keys($this->values);
  }
}
