<?php

namespace Irabbi360\LaravelAttributeMask\Concern;

use Illuminate\Support\Str;

/**
 * Trait for masking sensitive model attributes.
 *
 * When using this trait, models MUST implement one of the following:
 * 1. Define a `maskables()` method that returns an array of attribute names to mask
 * 2. Define a `$maskable` property with an array of attribute names to mask
 *
 * Example using maskables() method:
 *     public function maskables(): array
 *     {
 *         return ['email', 'phone'];
 *     }
 *
 * Example using $maskable property:
 *     protected $maskable = ['email', 'phone'];
 *
 * @property array $maskable The attributes that should be masked (property-based approach)
 */
trait HasMaskedAttributes
{
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        if ($this->shouldMaskAttribute($key, $value)) {
            return $this->maskValue($key, $value);
        }

        return $value;
    }

    protected function shouldMaskAttribute(string $key, mixed $value): bool
    {
        if (!config('attribute-mask.enabled', true)) {
            return false;
        }

        return in_array($key, $this->getMaskableAttributes(), true)
            && is_string($value)
            && $value !== '';
    }

    /**
     * Get the attributes that should be masked.
     * Checks for maskables() method first, then falls back to $maskable property.
     *
     * @return array
     * @throws \RuntimeException If neither maskables() method nor $maskable property is defined
     */
    protected function getMaskableAttributes(): array
    {
        if (method_exists($this, 'maskables')) {
            /** @phpstan-ignore-next-line */
            return $this->maskables();
        }

        if (property_exists($this, 'maskable')) {
            return $this->maskable;
        }

        throw new \RuntimeException(
            'Model ' . static::class . ' must implement either maskables() method or define $maskable property when using HasMaskedAttributes trait.'
        );
    }

    protected function maskValue(string $key, string $value): string
    {
        if (Str::contains($value, '@')) {
            return $this->maskEmail($value);
        }

        if ($this->isPhoneField($key, $value)) {
            return $this->maskPhone($value);
        }

        return $this->maskText($value);
    }

    protected function isPhoneField(string $key, string $value): bool
    {
        // Check if column name matches phone patterns
        $patterns = config('attribute-mask.phone_masking.patterns', [
            'phone',
            'phone_number',
            'mobile',
            'mobile_number',
            'telephone',
            'cell',
            'cell_phone',
        ]);

        $lowerKey = strtolower($key);
        foreach ($patterns as $pattern) {
            if (Str::is($pattern, $lowerKey)) {
                return true;
            }
        }

        // Fallback: check if value looks like a phone number
        return Str::contains($value, ['+', '-', '(', ')']) && 
               is_numeric(str_replace(['+', '-', ' ', '(', ')', '.'], '', $value));
    }

    protected function maskEmail(string $email): string
    {
        $config = config('attribute-mask.email_masking', []);
        $maskChar = config('attribute-mask.mask_char', '*');

        [$name, $domain] = explode('@', $email, 2);

        $showStart = $config['show_start'] ?? 1;
        $showEnd = $config['show_end'] ?? 1;
        $showDomain = $config['show_domain'] ?? true;

        $length = strlen($name);
        if ($length <= ($showStart + $showEnd)) {
            $maskedName = str_repeat($maskChar, $length);
        } else {
            $maskedName = substr($name, 0, $showStart)
                . str_repeat($maskChar, $length - ($showStart + $showEnd))
                . substr($name, -$showEnd);
        }

        return $showDomain ? $maskedName . '@' . $domain : $maskedName . '@' . str_repeat($maskChar, strlen($domain));
    }

    protected function maskPhone(string $phone): string
    {
        $config = config('attribute-mask.phone_masking', []);
        $maskChar = config('attribute-mask.mask_char', '*');

        $showStart = $config['show_start'] ?? 3;
        $showEnd = $config['show_end'] ?? 2;

        // Extract only digits
        $digits = preg_replace('/\D/', '', $phone);
        $length = strlen($digits);

        if ($length <= ($showStart + $showEnd)) {
            $masked = str_repeat($maskChar, $length);
        } else {
            $masked = substr($digits, 0, $showStart)
                . str_repeat($maskChar, $length - ($showStart + $showEnd))
                . substr($digits, -$showEnd);
        }

        // Preserve original format
        return $this->applyPhoneFormat($phone, $masked);
    }

    protected function applyPhoneFormat(string $original, string $masked): string
    {
        $result = '';
        $maskedIndex = 0;

        foreach (str_split($original) as $char) {
            if (is_numeric($char)) {
                $result .= $masked[$maskedIndex] ?? '*';
                $maskedIndex++;
            } else {
                $result .= $char;
            }
        }

        return $result;
    }

    protected function maskText(string $value, ?int $start = null, ?int $end = null): string
    {
        $config = config('attribute-mask.text_masking', []);
        $maskChar = config('attribute-mask.mask_char', '*');

        $start = $start ?? ($config['show_start'] ?? 3);
        $end = $end ?? ($config['show_end'] ?? 3);

        $length = strlen($value);

        if ($length <= ($start + $end)) {
            return str_repeat($maskChar, $length);
        }

        return substr($value, 0, $start)
            . str_repeat($maskChar, $length - ($start + $end))
            . substr($value, -$end);
    }
}