<?php
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
// | @copyright (c) 原点 All rights reserved.
// +----------------------------------------------------------------------
// | Author: 原点 <467490186@qq.com>
// +----------------------------------------------------------------------
// | Date: 2024/12/18
// +----------------------------------------------------------------------

declare (strict_types=1);

namespace yuandian\Container;

use yuandian\Container\Context\Context;

/**
 * 生命周期管理
 */
class LifecycleManager
{
    private static array $globalInstances = [];
    private static array $cache = []; // 缓存生命周期判断结果

    private static ?bool $isCoroutine = null;
    /**
     * 协程驱动
     */
    public static string $driver;

    /**
     * 获取全局实例
     */
    public static function getGlobal(string $id)
    {
        return self::$globalInstances[$id] ?? null;
    }

    /**
     * 设置全局实例
     */
    public static function setGlobal(string $id, $instance): void
    {
        self::$globalInstances[$id] = $instance;
    }

    public static function getContext(string $id): mixed
    {
        return Context::get($id);
    }

    public static function setContext(string $id, $instance): void
    {
        Context::set($id, $instance);
    }

    /**
     * 缓存生命周期判断结果
     */
    public static function cacheLifecycle(string $id, bool $isRequestScope): bool
    {
        self::$cache[$id] = $isRequestScope;
        return $isRequestScope;
    }

    /**
     * 获取缓存的生命周期判断结果
     */
    public static function getCachedLifecycle(string $id): ?bool
    {
        return self::$cache[$id] ?? null;
    }

    public static function isCoroutine(): bool
    {
        if (static::$isCoroutine !== null) {
            return static::$isCoroutine;
        }
        // 支持 Webman
        if (class_exists(\Workerman\Worker::class)) {
            self::$driver = match (\Workerman\Worker::$eventLoopClass) {
                \Workerman\Events\Swoole::class => 'Swoole',
                \Workerman\Events\Swow::class => 'Swow',
                \Workerman\Events\Fiber::class => 'Fiber',
                default => '',
            };
            static::$isCoroutine = !empty(self::$driver);
            return static::$isCoroutine;
        }
        // 支持 Swoole 协程
        if (class_exists(\Swoole\Coroutine::class) && \Swoole\Coroutine::getCid() > 0) {
            self::$driver = 'Swoole';
            static::$isCoroutine = true;
            return static::$isCoroutine;
        }
        // 支持 Swow 协程
        if (class_exists(\Swow\Coroutine::class) && \Swow\Coroutine::getCurrent()) {
            self::$driver = 'Swow';
            static::$isCoroutine = true;
            return static::$isCoroutine;
        }
        static::$isCoroutine = false;
        return static::$isCoroutine;
    }
}

LifecycleManager::isCoroutine();