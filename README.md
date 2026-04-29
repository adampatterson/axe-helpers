# Axe Helpers

Theme Helpers for [Axe](https://github.com/adampatterson/axe)

## Local Dev

Without needing to modify the `composer.json` file. Run from the theme root, this will symlink the package into the theme's vendor directory.

```shell
ln -s ~/Sites/packages/axe-helpers/ ./vendor/adampatterson/axe-helpers
```

Otherwise, you can add the local package to your `composer.json` file.

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "/Sites/packages/axe-helpers"
    }
  ]
}
```
