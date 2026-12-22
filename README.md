<!-- <delete> -->
# Laracord Plugin Skeleton

A starting point for creating [Laracord](https://laracord.com) plugins.

1. Press the **Use this template** button to create a new repository.
2. Clone your repository and run `php configure.php` to name your plugin.
3. Make something great!

To learn more about plugins, check out the [documentation](https://laracord.com/docs/3.x/plugins).

---

<!-- </delete> -->
# :package_name

:package_description

## Installation

Install the plugin using Composer:

```bash
composer require :vendor_slug/:package_slug
```

Then, register the plugin in your `BotServiceProvider`:

```php
use VendorName\Skeleton\SkeletonPlugin;

return $bot->plugins([
    new SkeletonPlugin,
]);
```

## Testing

```bash
composer test
```

## License

:package_name is provided under the [MIT License](LICENSE.md).
