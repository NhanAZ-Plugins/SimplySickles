# SimplySickles

SimplySickles adds iron, golden, diamond, and netherite sickles to Axolotl-PM. Each sickle harvests a different area of crops and replants the harvested crop.

## Requirements

- Axolotl-PM 5.x. The current build is checked against Axolotl-PM 5.51.3.
- PHP 8.4 or newer.
- [Customies](https://github.com/AxolotlBucketLabs/Customies) installed as a plugin.
- [DevTools](https://github.com/AxolotlBucketLabs/DevTools) 4.1.3 for folder loading and PHAR builds.
- [ResourcePackManager](https://github.com/AxolotlBucketLabs/ResourcePackManager) 2.1.0 as a shared virion during folder-plugin development.

Customies and SimplySickles both load during `STARTUP`. Keep Customies installed in `plugins/` before starting the server. ResourcePackManager compiles the pack from `resources/SimplySickles/` and unregisters it when the plugin stops.

## Installation

For folder-plugin development, install the `Customies.phar` and `DevTools.phar` files in the server's `plugins/` directory. Install the ResourcePackManager virion in the server's `virions/ResourcePackManager/` directory, then copy this repository to `plugins/SimplySickles/`.

For deployment, build `SimplySickles.phar` with DevTools and install the generated PHAR in `plugins/`. The build shades ResourcePackManager into the plugin PHAR. Customies remains a separate plugin dependency.

## Crafting recipes

Iron, golden, and diamond sickles use the same shaped recipe with their matching material. The netherite sickle is crafted by upgrading a diamond sickle with a netherite ingot at the smithing table.

## Development

Install the locked development dependencies before running local checks:

```sh
composer install
vendor/bin/phpstan analyse --configuration=phpstan.neon.dist --no-progress
vendor/bin/php-cs-fixer check --config=.php-cs-fixer.php --diff --using-cache=no
```

The GitHub Actions workflow checks PHP 8.4, PHPStan at level `max`, the pinned Axolotl-PM 5.51.3 source, the current Customies API, and the standalone PHAR build through DevTools 4.1.3.

## Credits

This project is based on the original SimplySickles plugin by Taylor-pm-pl. The Axolotl-PM port keeps the original sickle behavior and resource-pack assets while replacing the old Customies and libCustomPack integration.
