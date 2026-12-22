#!/usr/bin/env php
<?php

$authorName = ask('Author name', run('git config user.name') ?: 'Author');
$authorEmail = ask('Author email', run('git config user.email') ?: 'author@example.com');

$remote = preg_split('#[:/]#', run('git config remote.origin.url'));
$vendorName = ask('Vendor name', count($remote) > 1 ? $remote[count($remote) - 2] : $authorName);
$vendorNamespace = ask('Vendor namespace', studly($vendorName));

$packageName = ask('Package name', basename(__DIR__));
$packageSlug = slug($packageName);
$description = ask('Package description', 'A Laracord plugin.');

$name = preg_replace('/^laracord-|-plugin$/', '', $packageSlug);
$className = ask('Class name', studly($name));

line();
line('Author:    '.info("{$authorName} <{$authorEmail}>"));
line('Package:   '.info(slug($vendorName)."/{$packageSlug}"));
line('Plugin:    '.info("{$vendorNamespace}\\{$className}\\{$className}Plugin"));
line();

if (! confirm('Create the plugin?')) {
    exit(1);
}

$replacements = [
    ':author_name' => $authorName,
    ':author_email' => $authorEmail,
    ':vendor_name' => $vendorName,
    ':vendor_slug' => slug($vendorName),
    ':package_name' => $packageName,
    ':package_slug' => $packageSlug,
    ':package_description' => $description,
    'VendorName' => $vendorNamespace,
    'Skeleton' => $className,
    'skeleton' => $name,
];

foreach (files() as $file) {
    $contents = preg_replace('/^[^\n]*<delete>.*<\/delete>[^\n]*\n/ms', '', file_get_contents($file));

    if ($file === __DIR__.'/composer.json') {
        $contents = strtr($contents, array_map(
            fn ($value) => substr(json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 1, -1),
            $replacements
        ));
    }

    file_put_contents($file, strtr($contents, $replacements));

    rename($file, str_replace('Skeleton', $className, $file));
}

unlink(__FILE__);

if (confirm('Install the dependencies?')) {
    passthru('composer install');
    passthru('composer exec pint -- --quiet');
}

line();
line('Your plugin is ready.');

/**
 * Ask a question.
 */
function ask(string $question, string $default = ''): string
{
    $answer = readline($question.($default !== '' ? " [{$default}]" : '').': ');

    return trim((string) $answer) ?: $default;
}

/**
 * Ask for confirmation.
 */
function confirm(string $question): bool
{
    return in_array(strtolower(ask("{$question} (yes/no)", 'yes')), ['y', 'yes']);
}

/**
 * Write a line to the console.
 */
function line(string $line = ''): void
{
    echo $line.PHP_EOL;
}

/**
 * Highlight the text.
 */
function info(string $text): string
{
    return "\e[32m{$text}\e[39m";
}

/**
 * Run a command.
 */
function run(string $command): string
{
    return trim((string) shell_exec($command));
}

/**
 * Convert the text to a slug.
 */
function slug(string $text): string
{
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
}

/**
 * Convert the text to studly case.
 */
function studly(string $text): string
{
    return str_replace(' ', '', ucwords(preg_replace('/[^A-Za-z0-9]+/', ' ', $text)));
}

/**
 * Retrieve the files of the plugin.
 */
function files(): array
{
    return [
        ...glob(__DIR__.'/*.json'),
        ...glob(__DIR__.'/*.md'),
        ...glob(__DIR__.'/.github/workflows/*.yml'),
        ...glob(__DIR__.'/src/*.php'),
        ...glob(__DIR__.'/src/*/*.php'),
        ...glob(__DIR__.'/tests/*.php'),
    ];
}
