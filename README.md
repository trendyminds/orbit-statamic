# Orbit Statamic

An Orbit adapter for Statamic

## Installation

1. Install package `trendyminds/orbit-statamic`
2. Add your site key to your `.env` as `ORBIT_KEY=my_site_key`
3. Setup a scheduled task to run `php artisan orbit:sync` at a regular interval (preferably hourly)

The key is read through the `orbit-statamic.key` config value, so it works when the config is cached (`php artisan optimize`). To customize it, publish the config with `php artisan vendor:publish --tag=orbit-statamic-config`.
