<?php

namespace Tests;

use BadMethodCallException;
use Dhenfie\Accessible\Accessible;
use OutOfBoundsException;
use PHPUnit\Framework\TestCase;
use function Dhenfie\Accessible\accessible;

class AccessibleTest extends TestCase
{
    public function test_inspect()
    {
        $inspect = Accessible::inspect(new PersonStub('Taylor', 23));
        self::assertInstanceOf(Accessible::class, $inspect);
    }

    public function test_invoke_magic_method()
    {
        $person = new PersonStub('Taylor Otwell', 23);
        self::assertEquals('Taylor Otwell', Accessible::inspect($person)->getName());
        self::assertEquals('Taylor Otwell Hay', Accessible::inspect($person)->getPerson(['Taylor', 'Otwell'], 'Hay'));
    }

    public function test_call_protected_method()
    {
        $person = new PersonStub('Taylor', 23);
        self::assertEquals('23', accessible($person)->getAge());
    }

    public function test_call_public_method_transparently()
    {
        $person = new PersonStub('taylor', 23);
        self::assertEquals('Hello taylor', accessible($person)->getMessage('Hello'));
    }

    public function test_call_undefined_method()
    {
        self::expectException(BadMethodCallException::class);
        Accessible::inspect(new PersonStub('taylor', 23))->undefined();
    }

    public function test_helper()
    {
        self::assertInstanceOf(Accessible::class, accessible(new class {}));
    }

    public function test_helper_accessible()
    {
        self::assertEquals('Taylor', accessible(new PersonStub('Taylor', 23))->getName());
    }

    public function test_get_value_property()
    {
        $person = new PersonStub('Fajar Susilo', 23);
        self::assertEquals('Fajar Susilo', accessible($person)->name);
    }

    public function test_set_value_property()
    {
        $person = new PersonStub('Fajar Susilo', 23);

        self::assertEquals(23, accessible($person)->age);

        accessible($person)->age = 17;

        self::assertEquals(17, accessible($person)->age);
    }

    public function test_public_property_is_accessed_transparently()
    {
        $person = new PersonStub('Fajar Susilo', 23);

        self::assertEquals('Taylor', accessible($person)->nickname);

        accessible($person)->nickname = 'Otwell';

        self::assertEquals('Otwell', accessible($person)->nickname);
    }

    public function test_isset_property()
    {
        $person = new PersonStub('Fajar Susilo', 23);

        self::assertTrue(isset(accessible($person)->name));
        self::assertTrue(isset(accessible($person)->nickname));
        self::assertFalse(isset(accessible($person)->undefined));
    }

    public function test_get_undefined_property()
    {
        self::expectException(OutOfBoundsException::class);
        accessible(new PersonStub('Fajar Susilo', 23))->undefined;
    }

    public function test_set_undefined_property()
    {
        self::expectException(OutOfBoundsException::class);
        accessible(new PersonStub('Fajar Susilo', 23))->undefined = 'value';
    }
}
