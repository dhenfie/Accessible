# Accessible

[![Latest Version](https://img.shields.io/packagist/v/dhenfie/accessible.svg)](https://packagist.org/packages/dhenfie/accessible)
[![PHP Version](https://img.shields.io/packagist/php-v/dhenfie/accessible.svg)](https://packagist.org/packages/dhenfie/accessible)
[![License](https://img.shields.io/packagist/l/dhenfie/accessible.svg)](https://packagist.org/packages/dhenfie/accessible)

A small utility to access **private** and **protected** methods and properties of an object from the outside.

## Requirements

- PHP `^8.6`

## Installation

Install the package via [Composer](https://getcomposer.org):

```bash
composer require dhenfie/accessible
```

## Usage

Wrap the target object with `accessible()` (or `Accessible::inspect()`) and then use its
non-public members as if they were public.

Consider the following class:

```php
class Person
{
    public string $nickname = 'Fajar';

    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    private function getFilterName(string $filter): string
    {
        return $filter === 'uppercase' ? strtoupper($this->name) : $this->name;
    }

    protected function getAge(): int
    {
        return 25;
    }

    public function getMessage(string $message): string
    {
        return $message . ' ' . $this->name;
    }
}
```

### Calling non-public methods

```php
<?php

use function Dhenfie\Accessible\accessible;

require 'vendor/autoload.php';

$person = new Person('Fajar Susilo');

// Call a private method.
echo accessible($person)->getFilterName('uppercase'); // FAJAR SUSILO

// Call a protected method.
echo accessible($person)->getAge(); // 25
```

Arguments are passed through to the inspected method, including named arguments:

```php
echo accessible($person)->getFilterName(filter: 'uppercase');
```

### Reading and writing non-public properties

```php
<?php

use function Dhenfie\Accessible\accessible;

require 'vendor/autoload.php';

$person = new Person('Fajar Susilo');

// Read a private property.
echo accessible($person)->name; // Fajar Susilo

// Write a private property.
accessible($person)->name = 'Taylor Otwell';
echo accessible($person)->name; // Taylor Otwell
```

### Behavior for public members

All members are accessed transparently, regardless of visibility. Public methods and
properties are delegated to the target object exactly as usual, so no special handling is
needed:

```php
echo accessible($person)->getMessage('Hello'); // Hello Fajar Susilo
echo accessible($person)->nickname;            // Fajar
```

Checking for a property with `isset()` also works for any visibility:

```php
isset(accessible($person)->name); // true (private)
```

Accessing a member that does not exist throws an exception:

- an undefined method throws `BadMethodCallException`,
- an undefined property throws `OutOfBoundsException`.

## API

| Entry point | Description |
| --- | --- |
| `accessible(object $object): Accessible` | Helper function. Short syntax for `Accessible::inspect()`. |
| `Accessible::inspect(object $object): Accessible` | Wrap an object for inspection. |
| `Accessible::__call(string $name, array $arguments)` | Invoke a method (any visibility). |
| `Accessible::__get(string $name)` | Read a property (any visibility). |
| `Accessible::__set(string $name, $value)` | Write a property (any visibility). |
| `Accessible::__isset(string $name)` | Check whether a property exists. |

## Limitations

Because `Accessible` relies on PHP magic methods, target members whose names collide with
`Accessible`'s own members (for example `reflectionClass`, `instanceObject`, or `inspect`)
are not intercepted and cannot be accessed through the wrapper.

## Testing

```bash
vendor/bin/phpunit
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for the list of changes.

## License

Released under the [MIT License](https://opensource.org/licenses/MIT).
