<?php
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
// | @copyright (c) 原点 All rights reserved.
// +----------------------------------------------------------------------
// | Author: 原点 <467490186@qq.com>
// +----------------------------------------------------------------------
// | Date: 2025/10/23
// +----------------------------------------------------------------------

declare (strict_types=1);

namespace yuandian\Container\Context;

use ArrayObject;
use yuandian\Container\LifecycleManager;

class Context implements ContextInterface
{
    /**
     * @var class-string<ContextInterface>
     */
    protected static string $driver;

    /**
     * @inheritDoc
     */
    public static function get(?string $name = null, mixed $default = null): mixed
    {
        return static::$driver::get($name, $default);
    }

    /**
     * @inheritDoc
     */
    public static function set(string $name, $value): void
    {
        static::$driver::set($name, $value);
    }

    /**
     * @inheritDoc
     */
    public static function has(string $name): bool
    {
        return static::$driver::has($name);
    }

    /**
     * @inheritDoc
     */
    public static function reset(?ArrayObject $data = null): void
    {
        static::$driver::reset($data);
    }

    /**
     * @inheritDoc
     */
    public static function destroy(): void
    {
        static::$driver::destroy();
    }

    /**
     * @return void
     */
    public static function initDriver(): void
    {
        $eventLoopClass = LifecycleManager::$driver;
        static::$driver ??= match ($eventLoopClass) {
            'Swoole' => Swoole::class,
            'Swow' => Swow::class,
            default => Fiber::class,
        };
    }
}

Context::initDriver();