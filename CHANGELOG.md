# CHANGELOG

## 1.0.0 - 2026-12-29

### Added
- Content element example (`SkeletonController` + Twig template) showing a `tl_skeleton` record.
- Back end table example: `tl_skeleton` DCA, `SkeletonModel`, back end module.
- EN / FR translations, used from PHP and Twig.
- PHPUnit tests, PHPStan config, GitHub Actions CI (PHP 8.3 / 8.4), `composer ci` script.
- `bin/rename-bundle.php` to rename the bundle in one command.

### Changed
- Targets Contao 5.7, Symfony 7.4 and PHP 8.3; Rector uses the PHP 8.3 and Contao 5 sets.
- Package renamed to `webexmachina/contao-skeleton-bundle`.
- Back end page and menu entry labels are now translated.

### Fixed
- `composer rector-dry` used `--dryrun` instead of `--dry-run`.
- Rector and ECS configs used options removed from current versions (`strictBooleans`, `strict`).
- Menu listener crashed when there was no current request or no `content` node.
