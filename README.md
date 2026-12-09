# Disable Random Content Redirect

A single-file WordPress must-use (MU) plugin that disables the random content redirect introduced in WordPress 7.2. It applies to the default `/random/` URL, a customised random base and archive-specific variants. WordPress ignores the random query variable, hides the random base field in Permalink Settings and omits the feature when generating rewrite rules.

## Installation

1. Download [the PHP file](srh-disable-random-content-redirect.php), using GitHub’s **Download raw file** button, or extract it from the source ZIP.
2. Copy the file directly to `wp-content/mu-plugins/srh-disable-random-content-redirect.php`. Create the directory if needed. For installations that define `WPMU_PLUGIN_DIR`, use that directory.
3. Check **Plugins → Must-Use** for **Disable Random Content Redirect**. WordPress loads the file automatically, including on every site in a multisite installation.

On an existing 7.2 installation, regenerate any previously stored random rewrite rules once by saving **Settings → Permalinks** with the current settings. With WP-CLI, use `wp rewrite flush`. Rewrite rules are stored per site on multisite.

## Verification

On WordPress 7.2, open **Settings → Permalinks** and confirm the random base field is absent. Visit the site's former random URL and confirm it no longer sends you to a randomly selected post. The response depends on your site's other routes and content.

To check the effective filter value with WP-CLI:

```sh
wp eval "var_export( apply_filters( 'wp_enable_random_content_redirect', true ) );"
```

Expected output: `false`. Older WordPress versions can load the file ahead of an upgrade. The filter takes effect when core supports it.

## Updates and removal

Replace the PHP file in place to update. To restore the core feature, remove the file and refresh permalinks once. The plugin writes no options and requires no build step.

## Contributing

Open an issue with your WordPress version, permalink structure and steps to reproduce. For changes, open a pull request and check PHP syntax with `php -l srh-disable-random-content-redirect.php`.

## Licence and references

Released under [GPL-2.0-or-later](LICENSE).

- [WordPress 7.2 core developer note](https://make.wordpress.org/core/2026/11/05/your-content-is-going-to-get-more-random/)
- [WordPress must-use plugin handbook](https://developer.wordpress.org/advanced-administration/plugins/mu-plugins/)
