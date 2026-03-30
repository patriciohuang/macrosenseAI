<?php
namespace App\Core;

class Container
{
    private array $bindings  = [];
    private array $instances = [];

    public function bind(string $interface, string $concrete): void
    {
        $this->bindings[$interface] = $concrete;
    }

    public function get(string $className): object
    {
        if (isset($this->instances[$className])) {
            return $this->instances[$className];
        }

        if (isset($this->bindings[$className])) {
            $className = $this->bindings[$className];
        }

        $reflection  = new \ReflectionClass($className);
        $constructor = $reflection->getConstructor();

        if (!$constructor) {
            return new $className();
        }

        $dependencies = array_map(function (\ReflectionParameter $param) use ($className) {
            $type = $param->getType();
            if ($type && !$type->isBuiltin()) {
                return $this->get($type->getName());
            }
            throw new \Exception("Cannot resolve primitive dependency '{$param->getName()}' in $className");
        }, $constructor->getParameters());

        $instance = $reflection->newInstanceArgs($dependencies);
        $this->instances[$className] = $instance;
        return $instance;
    }
}