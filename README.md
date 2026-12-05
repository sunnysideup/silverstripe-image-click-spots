# Silverstripe image-click-spots module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-image-click-spots.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-image-click-spots)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-image-click-spots/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-image-click-spots/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-image-click-spots/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-image-click-spots?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/image-click-spots/version)](https://packagist.org/packages/sunnysideup/image-click-spots)
[![License](https://poser.pugx.org/sunnysideup/image-click-spots/license)](https://packagist.org/packages/sunnysideup/image-click-spots)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/image-click-spots/d/monthly)](https://packagist.org/packages/sunnysideup/image-click-spots)


## TL;DR

Just add the extension to any DataObject.

```yml

MyDataObject:
  extensions:
    - Sunnysideup\ImageClickSpots\Extension\ImageClickSpotsExtension
```

### Outstanding issues (Silverstripe 6 review)
- src/Model/DataPoint.php, composer.json: `jonom/silverstripe-image-coord` (only supports framework ^4, namespace is `JonoM\ImageCoord`, not the imported `Jonom\SilverStripeImageCoord`) is not SS6 compatible, so `ImageCoordField` does not exist; CMS fields break - major.
- src/Model/DataPoint.php: polymorphic `has_one Parent` with has_many `DataObject.Parent` reverse should be verified - minor.
- _config/config.yml: no extension is applied by default; must be attached in project config - minor.


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/image-click-spots
```

### Configuration



In the `_config` folder you will find the `image-click-spots.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `image-click-spots.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
