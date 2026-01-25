# Mask Eloquent attributes on retrieval like $casts

[![Latest Version on Packagist](https://img.shields.io/packagist/v/irabbi360/laravel-attribute-mask.svg?style=flat-square)](https://packagist.org/packages/irabbi360/laravel-attribute-mask)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/irabbi360/laravel-attribute-mask/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/irabbi360/laravel-attribute-mask/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/irabbi360/laravel-attribute-mask/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/irabbi360/laravel-attribute-mask/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/irabbi360/laravel-attribute-mask.svg?style=flat-square)](https://packagist.org/packages/irabbi360/laravel-attribute-mask)

Automatically mask sensitive Eloquent model attributes when retrieving them. This package allows you to define which attributes should be masked and customize how the masking is displayed.

## Features

- Mask sensitive attributes automatically on retrieval
- Support for emails, phone numbers, text, and more
- Highly configurable masking behavior
- Customize which characters to show at start/end
- Global or per-attribute masking rules

## Installation

You can install the package via composer:

```bash
composer require irabbi360/laravel-attribute-mask
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="laravel-attribute-mask-config"
```

## Configuration

The config file (`config/attribute-mask.php`) contains:

```php
return [
    'mask_char' => '*',  // Character used for masking
    
    'text_masking' => [
        'show_start' => 3,  // Characters to show at start
        'show_end' => 3,    // Characters to show at end
    ],
    
    'email_masking' => [
        'show_domain' => true,      // Show email domain
        'show_start' => 1,          // Characters to show at start of name
        'show_end' => 1,            // Characters to show at end of name
    ],
    
    'phone_masking' => [
        'show_start' => 3,  // Digits to show at start
        'show_end' => 2,    // Digits to show at end
    ],
    
    'enabled' => true,  // Global enable/disable
];
```

## Usage

Add the `HasMaskedAttributes` trait to your model and define `$maskable` array:

```php
use Irabbi360\LaravelAttributeMask\Concern\HasMaskedAttributes;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasMaskedAttributes;
    
    protected array $maskable = ['email', 'phone', 'ssn'];
}
```

Now when you retrieve a user:

```php
$user = User::find(1);

$user->email;  // j**n@example.com (instead of john@example.com)
$user->phone;  // 123***90 (instead of 1234567890)
$user->ssn;    // 123***789 (instead of 123456789)
```

### Customizing the Mask Character

Change the character used for masking in the config:

```php
'mask_char' => '#',  // Now shows as j##n@example.com
```

### Disabling Masking

Globally disable masking or check in config:

```php
'enabled' => false,  // Masking disabled globally
```

## Testing

```bash
composer test
```

The package includes comprehensive test suites:

- **Text Masking Tests** - Validates text attribute masking
- **Email Masking Tests** - Tests email-specific masking logic
- **Phone Masking Tests** - Tests phone number detection and masking
- **Global Configuration Tests** - Tests overall configuration behavior

All tests (21 passing) ensure the masking functionality works correctly across different scenarios.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Fazle Rabbi](https://github.com/irabbi360)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
