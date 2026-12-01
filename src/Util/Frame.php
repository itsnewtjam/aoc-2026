<?php
declare(strict_types=1);

namespace Itsnewtjam\Aoc2026\Util;

use Itsnewtjam\Aoc2026\Days\AbstractDay;

class Frame {
  public bool $cli;
  public array $args;
  public int $daysDone;
  public string $path;

  public function __construct(int $daysDone, array $args) {
    $this->cli = php_sapi_name() === 'cli';
    $this->args = $args;
    $this->daysDone = $daysDone;
    $this->path = $this->cli
      ? $this->args[1] ?? "{$daysDone}"
      : parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
  }

  public function display(): void {
    if ($this->isDay()) {
      $segments = explode('/', $this->path);
      $this->renderDay((int) array_pop($segments));
    } else {
      $this->renderRoot();
    }
  }

  public function getInput(int $day, int $part): string {
    $path = "./inputs/d{$day}p{$part}.txt";
    return file_exists($path) ? file_get_contents($path) : '';
  }

  private function isDay(): bool {
    if ($this->cli) {
      return !!preg_match('#\d{1,}#', $this->args[1] ?? '');
    } else {
      return !!preg_match('#/days/\d{1,}#', $this->path);
    }
  }

  private function renderDay(int $day): void {
    if (!$this->cli) {
      echo <<<HTML
        <p>
          <a href="/">
            Back to day list
          </a>
        </p>
      HTML;
    }

    $reflection = new \ReflectionClass("Itsnewtjam\\Aoc2026\\Days\\Day{$day}");
    /** @var AbstractDay **/
    $dayClass = $reflection->newInstance($this);
    $dayClass->render();
  }

  private function renderRoot(): void {
    if ($this->cli) {
      $reflection = new \ReflectionClass("Itsnewtjam\\Aoc2026\\Days\\Day{$this->daysDone}");
      /** @var AbstractDay **/
      $dayClass = $reflection->newInstance($this);
      $dayClass->render();
    } else {
      $daysHtml = '';
      for ($i = 1; $i <= $this->daysDone; $i++) {
        $daysHtml .= <<<HTML
          <li>
            <a href="/days/{$i}">
              Day {$i}
            </a>
          </li>
        HTML;
      }
      echo <<<HTML
        <ul>
          {$daysHtml}
        </ul>
      HTML;
    }
  }
}
