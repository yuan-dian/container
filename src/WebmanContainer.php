<?php
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
// | @copyright (c) 原点 All rights reserved.
// +----------------------------------------------------------------------
// | Author: 原点 <467490186@qq.com>
// +----------------------------------------------------------------------
// | Date: 2025/12/19
// +----------------------------------------------------------------------

declare (strict_types=1);

namespace yuandian\Container;

use Psr\Container\ContainerInterface;

use yuandian\Container\Exception\ClassNotFoundException;

/**
 * 兼容webman
 */
class WebmanContainer extends Container
{
    protected $container;

    public function __construct()
    {
        static::setInstance($this);
        $this->container = Container::getInstance();
    }

    public function get(string $id): mixed
    {
        return $this->container->make($id);
    }

}