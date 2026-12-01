# Advent of Code 2026

My solutions for [Advent of Code 2026](https://adventofcode.com/2026) using PHP.

## Project Structure

```
aoc-2026/
├── inputs/                 # Puzzle inputs
├── src/
│   ├── Days/
│   │   ├── DayXX.php       # Daily solutions
│   │   └── AbstractDay.php # Solution runner
│   └── Util/               # Util functions
│       └── Frame.php       # Solution scaffold
└── index.php               # Entry
```

## Setup

1. Create a new solution file:
```bash
cp src/Days/Day1.php src/Days/Day2.php
```

2. Update the day number:
```diff
- class Day1 extends AbstractDay {
-   public int $day = 1;
+ class Day2 extends AbstractDay {
+   public int $day = 2;
```

3. Add your puzzle input to `inputs/d2p1.txt` and `inputs/d2p2.txt`

## Commands

- Run today's solution:
```bash
php index.php
```

- Run a specific day:
```bash
php index.php 1
```

You can also view solutions in the browser by running:
```bash
php -S localhost:1337
```

## Progress

⭐ Total stars: 0/24

- [ ] Day 1
- [ ] Day 2
- [ ] Day 3
- [ ] Day 4
- [ ] Day 5
- [ ] Day 6
- [ ] Day 7
- [ ] Day 8
- [ ] Day 9
- [ ] Day 10
- [ ] Day 11
- [ ] Day 12
