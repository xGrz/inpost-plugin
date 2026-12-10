# Laravel InPost plugin (ShipX v1)
Requirements: Laravel 12+, PHP 8.2+, queue, cache, database

## Installation

In your project composer.json, in a repositories section add:
```json
"repositories": [
    {
        "type": "vcs",
        "url": "git@github.com:xGrz/inpost-plugin.git"
    }
]
```

Then run:
```commandline
composer require xgrz/inpost-plugin
```

```commandline
php artisan inpost:publish-config
php artisan inpost:publish-migrations
php artisan migrate 
```


## Sections

* [Package configuration](docs/config.md)
* [Parcels](docs/parcels.md)
* [Webhook](docs/webhook.md)
* [Shipment](docs/shipment.md)
* [Tracking](docs/tracking.md)
* [Events](docs/events.md)
* [Artisan commands](docs/commands.md) (local cache for inpost points)

From version 1.2.0 Laravel 11 support was dropped.
Plugin is no longer support for local points storage. 
All you have to do is to use InPost API directly.

[Map widget](docs/map-widget.md)