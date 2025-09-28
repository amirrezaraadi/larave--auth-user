<?php

namespace CNT\User\Services;


class CodeService
{
    private static $min = 100000;

    private static $max = 999999;

    private static $prefix = 'verify_code_';

    public static function generate()
    {
        return random_int(self::$min, self::$max);
    }

    public static function store($id, $code, $time, $type)
    {
        cache()->set(
            self::$prefix . $id,
            [
                'code' => $code,
                'type' => $type,
            ],
            $time
        );
    }

    public static function get($id)
    {
        return cache()->get(self::$prefix . $id);
    }

    public static function has($id)
    {
        return cache()->has(self::$prefix . $id);
    }

    public static function delete($id)
    {
        return cache()->forget(self::$prefix . $id);
    }


    public static function getRule()
    {
        return 'required|numeric|between:' . self::$min . ',' . self::$max;
    }


    public static function check($id, $code, $type = null)
    {
        $data = self::get($id);

        if (!$data) {
            return false;
        }

        if ($type && $data['type'] !== $type) {
            return false;
        }

        if ($data['code'] != $code) {
            return false;
        }

        self::delete($id);

        return true;
    }
}
