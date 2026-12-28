# Contao Skeleton Bundle

A starter bundle for Contao 5.7 (Symfony 7.4) and PHP 8.3+.

Clone it, run the rename script, and you get a working bundle with examples and quality tools already set up.

> [!WARNING]
> This bundle is experimental, any contributions are welcome!

## What's inside

| Example | Files |
|---|---|
| Content element (Twig) | `src/Controller/ContentElement/SkeletonController.php`, `contao/templates/content_element/skeleton.html.twig`, `contao/dca/tl_content.php` |
| Back end table + model | `contao/dca/tl_skeleton.php`, `src/Model/SkeletonModel.php`, `contao/config/config.php` |
| Custom back end page + menu entry | `src/Controller/BackendSkeletonController.php`, `src/EventListener/SkeletonBackendMenuListener.php`, `contao/templates/skeleton_bundle/skeleton.html.twig` |
| Translations (EN / FR) | `contao/languages/{en,fr}/*.php`, used from PHP (`TranslatorInterface`, domain `contao_*`) and Twig (`trans` filter) |
| Tests | `tests/` (PHPUnit 11) |
| CI | `.github/workflows/ci.yml` (PHP 8.3 and 8.4) |

The content element displays a published record of the `tl_skeleton` table, so the examples work together.

## Getting started

### 1. Get the code

Use the "Use this template" button on GitHub, or download the ZIP and extract it.

### 2. Rename the bundle

```bash
php bin/rename-bundle.php --vendor=Acme --name=Blog
```

This replaces `WebExMachina` / `Skeleton` / `skeleton` everywhere (namespaces, classes, table `tl_skeleton`, templates, file names) and sets the Composer package name (default `acme/contao-blog-bundle`, change it with `--package=`).

- `--dry-run` lists the changes without writing anything.
- Without options, the script asks the questions.
- Once done, the script deletes itself. `README.md`, `CHANGELOG.md` and `LICENSE` are not touched.
- Then update the authors and homepage in `composer.json`, and the file header in `ecs.php`.

### 3. Install the dependencies

```bash
composer update
```

### 4. Install it in a Contao project

Add the bundle as a path repository in the `composer.json` of your Contao 5.7 project, require it, then update the database (`contao:migrate`).

## Quality tools

| Command | What it does |
|---|---|
| `composer check-cs` | Check the coding standard (Contao Easy Coding Standard) |
| `composer fix-cs` | Fix the coding standard |
| `composer rector-dry` | Show the Rector changes without applying them |
| `composer rector` | Apply the Rector changes |
| `composer phpstan` | Static analysis (level 6) |
| `composer test` | Run PHPUnit |
| `composer ci` | Run all of the above, like the CI |

> [!NOTE]
> Version pins, to remove once Contao updates its tools:
> - `symplify/easy-coding-standard` is pinned `<13.3.16`: newer versions dropped a fixer still used by the Contao coding standard.
> - Rector uses the Contao 5 sets one by one (`CONTAO_50`, `CONTAO_51`, `CONTAO_53`) and the Symfony/Doctrine sets from the installed versions: the `UP_TO_CONTAO_5x` level sets of `contao/contao-rector` still use sets removed from Rector 2.6.2.

## Troubleshooting

- Use PHP 8.3+ with the `dom`, `intl` and `simplexml` extensions.
- After renaming, run `composer dump-autoload` if classes are not found.

## Contribution

This bundle is experimental and contributions are welcome! If you find a bug or have suggestions for improvements, feel free to submit an issue or pull request.

## License

This project is licensed under the [Apache 2.0](https://github.com/Web-Ex-Machina/contao-skeleton-bundle?tab=Apache-2.0-1-ov-file).
