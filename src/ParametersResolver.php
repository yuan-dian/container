<?php
// +----------------------------------------------------------------------
// | 
// +----------------------------------------------------------------------
// | @copyright (c) 原点 All rights reserved.
// +----------------------------------------------------------------------
// | Author: 原点 <467490186@qq.com>
// +----------------------------------------------------------------------
// | Date: 2024/12/24
// +----------------------------------------------------------------------

declare (strict_types=1);

namespace yuandian\Container;

use InvalidArgumentException;
use ReflectionFunctionAbstract;
use ReflectionNamedType;
use yuandian\Tools\reflection\MethodReflector;
use yuandian\Tools\reflection\ParameterReflector;

class ParametersResolver
{
    /**
     * 获取并解析所有参数值。
     *
     * @param MethodReflector|ReflectionFunctionAbstract $functionAbstract
     * @param array $vars
     * @return array 包含解析后的参数值的数组。
     * @throws \ReflectionException
     */
    public static function getArguments(MethodReflector|ReflectionFunctionAbstract $functionAbstract, array $vars = []): array
    {
        if ($functionAbstract->getNumberOfParameters() == 0) {
            return [];
        }

        // 判断数组类型 数字数组时按顺序绑定参数
        $isList = array_is_list($vars);
        $params = $functionAbstract->getParameters();
        $args = [];

        foreach ($params as $param) {
            $name = $param->getName();
            $reflectionType = $param->getType();

            // 可变参数处理
            if ($param->isVariadic()) {
                return array_merge($args, array_values($vars));
            }
            $value = null;

            // 按位置绑定
            if ($isList && !empty($vars)) {
                $value = array_shift($vars);
            }
            // 按名称绑定
            if (empty($value) && !$isList && array_key_exists($name, $vars)) {
                $value = $vars[$name];
            }
            // 默认值处理
            if (empty($value) && $param->isDefaultValueAvailable()) {
                $value = $param->getDefaultValue();
            }

            // 非标量类型参数（类/对象）
            if ($reflectionType instanceof ReflectionNamedType && $reflectionType->isBuiltin() === false) {
                $className = $reflectionType->getName();
                if ($className == 'self') {
                    $className = $param->getDeclaringClass()->getName();
                }
                $value = self::getClassInstance($className, $value, $param);
            }
            if ($value === null && !$reflectionType->allowsNull()) {
                throw new InvalidArgumentException('method param miss:' . $name);
            }

            $args[] = $value;
        }

        return $args;
    }

    /**
     * @param string $className
     * @param array $vars
     * @param ParameterReflector $param
     * @return mixed
     * @throws \ReflectionException
     * @date 2024/12/24 13:51
     * @author 原点 467490186@qq.com
     */
    protected static function getClassInstance(string $className, mixed $value, ParameterReflector $param): mixed
    {
        if ($value instanceof $className) {
            return $value;
        }
        $container = Container::getInstance();
        if ($param->isDefaultValueAvailable()) {
            $result = $container->has($className) ? $container->make($className) : $param->getDefaultValue();
        } else {
            $result = $container->make($className);
        }
        return $result;
    }
}