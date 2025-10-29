<?php
/**
 * This file is part of workerman.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    walkor<walkor@workerman.net>
 * @copyright walkor<walkor@workerman.net>
 * @link      http://www.workerman.net/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

declare(strict_types=1);

namespace yuandian\Container\Coroutine;

use Fiber;
use Swow\Coroutine;

/**
 * Class Swow
 */
class Swow implements CoroutineInterface
{

    /**
     * @var array
     */
    private array $callbacks = [];

    /**
     * @inheritDoc
     */
    public static function defer(callable $callable): void
    {
        $coroutine = Coroutine::getCurrent();
        $coroutine->callbacks[] = $callable;
    }

    /**
     * @inheritDoc
     */
    public static function create(callable $callable, ...$args): CoroutineInterface
    {
        return Coroutine::run($callable, ...$args);
    }

    /**
     * @inheritDoc
     */
    public function start(mixed ...$args): mixed
    {
        return $this->resume(...$args);
    }

    /**
     * @inheritDoc
     */
    public function id(): int
    {
        return Coroutine::getId();
    }

    /**
     * @inheritDoc
     */
    public static function suspend(mixed $value = null): mixed
    {
        return Coroutine::yield($value);
    }

    /**
     * @inheritDoc
     */
    public static function isCoroutine(): bool
    {
        return true;
    }
    /**
     * @inheritDoc
     */
    public function resume(mixed ...$args): mixed
    {
        return Coroutine::resume(...$args);
    }

    public static function getCurrent(): CoroutineInterface
    {
        return Coroutine::getCurrent();
    }

    /**
     * Destructor.
     */
    public function __destruct()
    {
        foreach (array_reverse($this->callbacks) as $callable) {
            $callable();
        }
    }
}