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
php artisan vendor:publish --tag="attribute-mask-config"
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

### Basic Usage - Property-Based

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

### Method-Based (Recommended)

Define maskable attributes using the `maskables()` method:

```php
use Irabbi360\LaravelAttributeMask\Concern\HasMaskedAttributes;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasMaskedAttributes;
    
    /**
     * Get the attributes that should be maskable.
     *
     * @return array<string, string>
     */
    protected function maskables(): array
    {
        return [
            'email',
            'phone',
            'phone_number',
            'mobile',
            'ssn',
        ];
    }
}
```

### Retrieving Masked Attributes

When you retrieve a user, sensitive attributes are automatically masked:

```php
$user = User::find(1);

// Email masking (default: show_domain=true, show_start=1, show_end=1)
$user->email;  // t**t@example.com (instead of test@example.com)

// Phone masking (auto-detected by column name)
$user->phone;          // 123***90 (instead of 1234567890)
$user->phone_number;   // 555***7890 (instead of 5551234567)
$user->mobile;         // 987***10 (instead of 9876543210)

// Text masking
$user->ssn;    // 123***789 (instead of 123456789)
```

### Email Masking Examples

#### With `show_domain: true` (Default)
```php
// Config
'email_masking' => [
    'show_domain' => true,
    'show_start' => 1,
    'show_end' => 1,
],

// Results
'test@example.com'      → 't**t@example.com'
'john.doe@example.com'  → 'j**e@example.com'
'admin@company.co.uk'   → 'a***n@company.co.uk'
```

#### With `show_domain: false`
```php
// Config
'email_masking' => [
    'show_domain' => false,
    'show_start' => 1,
    'show_end' => 1,
],

// Results
'test@example.com'      → 't*********s@******'
'john.doe@example.com'  → 'j**e************e@******'
'admin@company.co.uk'   → 'a***n************n@******'
```

### Phone Number Masking

The package automatically detects phone fields by column name:

```php
// Supported column names:
'phone', 'phone_number', 'mobile', 'mobile_number', 
'telephone', 'cell', 'cell_phone'

// Config
'phone_masking' => [
    'show_start' => 3,  // Show first 3 digits
    'show_end' => 2,    // Show last 2 digits
    'patterns' => ['phone', 'phone_number', 'mobile', ...],
],

// Results
'1234567890'      → '123****90'
'+1-555-123-4567' → '+155-***-45'
'(555) 987-6543'  → '(555) ***-45'
```

### Text Masking

For general text attributes:

```php
// Config
'text_masking' => [
    'show_start' => 3,
    'show_end' => 3,
],

// Results
'123456789'    → '123***789'
'secretpassword' → 'sec********rd'
'API_KEY_12345' → 'API***345'
```

### Customizing the Mask Character

Change the character used for masking in the config:

```php
'mask_char' => '#',
```

Results:
```php
// Before
'test@example.com'  → 't**t@example.com'

// After with mask_char '#'
'test@example.com'  → 't##t@example.com'
```

### Disabling Masking

Disable masking globally:

```php
'enabled' => false,  // Masking disabled globally
```

Or disable for specific retrieval:

```php
// Temporarily disable masking
config(['attribute-mask.enabled' => false]);

$user = User::find(1);
$user->email;  // Returns unmasked: test@example.com

// Re-enable
config(['attribute-mask.enabled' => true]);
```

### Advanced Configuration

Customize show_start and show_end for each masking type:

```php
// Show more of email name
'email_masking' => [
    'show_domain' => true,
    'show_start' => 3,  // Show first 3 characters
    'show_end' => 2,    // Show last 2 characters
],

// Results
'john.doe@example.com' → 'joh****oe@example.com'
'test@example.com'     → 'tes*@example.com'

// Show less of phone number
'phone_masking' => [
    'show_start' => 1,
    'show_end' => 1,
    'patterns' => ['phone', 'phone_number', 'mobile', ...],
],

// Results
'1234567890' → '1********0'
'555-123-4567' → '5-****-67'
```

### Custom Phone Patterns

Add custom phone column names to auto-detection:

```php
'phone_masking' => [
    'show_start' => 3,
    'show_end' => 2,
    'patterns' => [
        'phone',
        'phone_number',
        'mobile',
        'mobile_number',
        'telephone',
        'cell',
        'cell_phone',
        'whatsapp',  // Custom pattern
        'fax_number', // Custom pattern
    ],
],
```

## Testing

```bash
composer test
```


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
