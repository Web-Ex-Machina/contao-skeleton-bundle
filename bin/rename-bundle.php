<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

/*
 * Renames the skeleton into your own bundle (namespace, class names, table, templates, package).
 *
 * Usage: php bin/rename-bundle.php --vendor=Acme --name=Blog [--package=acme/contao-blog-bundle] [--dry-run]
 *
 * The script deletes itself once done (unless --dry-run).
 */

$options = getopt('', ['vendor:', 'name:', 'package:', 'dry-run', 'help']);

if (isset($options['help'])) {
    echo "Usage: php bin/rename-bundle.php --vendor=Acme --name=Blog [--package=acme/contao-blog-bundle] [--dry-run]\n";
    exit(0);
}

$ask = static function (string $question, string|null $default = null): string {
    $answer = readline($question . (null !== $default ? " [$default]" : '') . ': ');

    return '' !== trim((string) $answer) ? trim((string) $answer) : (string) $default;
};

$toCase = static fn (string $value, string $separator): string => strtolower((string) preg_replace('/(?<!^)[A-Z]/', $separator . '$0', $value));

$vendor = (string) ($options['vendor'] ?? $ask('Vendor namespace (e.g. Acme)'));
$name = (string) ($options['name'] ?? $ask('Bundle name without "Bundle" (e.g. Blog)'));
$name = (string) preg_replace('/Bundle$/', '', $name);

foreach (['vendor' => $vendor, 'name' => $name] as $label => $value) {
    if (!preg_match('/^[A-Z][A-Za-z0-9]*$/', $value)) {
        fwrite(STDERR, "Invalid $label \"$value\": use PascalCase letters and digits only.\n");
        exit(1);
    }
}

$kebab = $toCase($name, '-');
$snake = $toCase($name, '_');
$package = (string) ($options['package'] ?? $ask('Composer package name', $toCase($vendor, '-') . "/contao-$kebab-bundle"));
$dryRun = isset($options['dry-run']);

// Order matters: the most specific strings first
$replacements = [
    'webexmachina/contao-skeleton-bundle' => $package,
    'contao-skeleton-bundle' => "contao-$kebab-bundle",
    'WebExMachina' => $vendor,
    'Skeleton' => $name,
    'skeleton-' => "$kebab-",
    'skeleton' => $snake,
];

$root = dirname(__DIR__);
$self = realpath(__FILE__);
$skipDirs = ['.git', 'vendor', 'var', 'node_modules', '.phpunit.cache'];
$skipFiles = ['LICENSE', 'README.md', 'CHANGELOG.md', 'composer.lock'];

$iterator = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        static fn (SplFileInfo $file): bool => !($file->isDir() && in_array($file->getFilename(), $skipDirs, true)),
    ),
    RecursiveIteratorIterator::CHILD_FIRST,
);

$renames = [];

foreach ($iterator as $file) {
    /** @var SplFileInfo $file */
    $path = $file->getPathname();

    if ($file->isFile() && $file->getRealPath() !== $self && !in_array($file->getFilename(), $skipFiles, true)) {
        $content = (string) file_get_contents($path);
        $updated = strtr($content, $replacements);

        if ($updated !== $content) {
            echo 'edit    ' . substr($path, strlen($root) + 1) . "\n";

            if (!$dryRun) {
                file_put_contents($path, $updated);
            }
        }
    }

    // Children come first (CHILD_FIRST), so renaming a folder never breaks a pending path
    $newName = strtr($file->getFilename(), $replacements);

    if ($newName !== $file->getFilename()) {
        $renames[$path] = $file->getPath() . '/' . $newName;
    }
}

foreach ($renames as $from => $to) {
    echo 'rename  ' . substr($from, strlen($root) + 1) . ' -> ' . substr($to, strlen($root) + 1) . "\n";

    if (!$dryRun) {
        rename($from, $to);
    }
}

if ($dryRun) {
    echo "\nDry run: nothing changed.\n";
    exit(0);
}

// Remove the rename helper from composer.json and delete this script
$composerJson = "$root/composer.json";
file_put_contents($composerJson, str_replace(",\n        \"rename\": \"@php bin/rename-bundle.php\"", '', (string) file_get_contents($composerJson)));
unlink((string) $self);
@rmdir(__DIR__);

echo "\nDone: {$vendor}\\{$name}Bundle is ready. Run \"composer update\", then update README.md and CHANGELOG.md.\n";
