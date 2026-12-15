# Changelog

## 1.2.0 - 2026-12-15

- Added `Column::sortKey()` for sorting collections by a computed value, with
  optional case-insensitive comparison.
- Changed `applySortBy()` to compare values by type: `null` first, enums by
  value, dates chronologically, and mixed scalars as strings.

## 1.1.0 - 2026-12-09

- Added optional
  [PiranhaToast](https://github.com/PiranhaSoftware/laravel-toast) integration.

## 1.0.0 - 2026-12-01

- Initial release.
