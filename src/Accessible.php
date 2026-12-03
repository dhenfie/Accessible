<?php

namespace Dhenfie\Accessible;

use BadMethodCallException;
use OutOfBoundsException;
use ReflectionClass;
use ReflectionException;

class Accessible
{
    /**
     * Instance of ReflectionClass
     *
     * @var ReflectionClass
     */
    private ReflectionClass $reflectionClass;

    /**
     * Target Object
     *
     * @var object
     */
    private object $instanceObject;

    /**
     * Create Accessible object
     *
     * @param  object  $instanceObject
     */
    public function __construct(object $instanceObject)
    {
        $this->instanceObject = $instanceObject;
        $this->reflectionClass = new ReflectionClass($this->instanceObject);
    }

    /**
     * Read a property (public, protected, or private) of the target object.
     *
     * @throws OutOfBoundsException when the property does not exist
     */
    public function __get(string $name)
    {
        try {
            return $this->reflectionClass
                ->getProperty($name)
                ->getValue($this->instanceObject);
        } catch (ReflectionException $exception) {
            throw new OutOfBoundsException($exception->getMessage(), 0, $exception);
        }
    }

    /**
     * Write a property (public, protected, or private) of the target object.
     *
     * @throws OutOfBoundsException when the property does not exist
     */
    public function __set(string $name, $value): void
    {
        try {
            $this->reflectionClass
                ->getProperty($name)
                ->setValue($this->instanceObject, $value);
        } catch (ReflectionException $exception) {
            throw new OutOfBoundsException($exception->getMessage(), 0, $exception);
        }
    }

    /**
     * Determine whether a property exists on the target object.
     */
    public function __isset(string $name): bool
    {
        return $this->reflectionClass->hasProperty($name);
    }

    /**
     * Call a method (public, protected, or private) on the target object.
     *
     * @throws BadMethodCallException|ReflectionException when the method does not exist
     */
    public function __call(string $name, array $arguments)
    {
        try {
            $inspector = $this->reflectionClass->getMethod($name);
        } catch (ReflectionException $exception) {
            throw new BadMethodCallException($exception->getMessage(), 0, $exception);
        }

        return $inspector->invokeArgs($this->instanceObject, $arguments);
    }

    /**
     * Inspect target object and return Accessible instance
     *
     * @param  object  $object
     * @return self
     */
    public static function inspect(object $object): self
    {
        return new self($object);
    }
}
