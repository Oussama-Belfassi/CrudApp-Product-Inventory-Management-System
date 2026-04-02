<?php

namespace app\helpers;

class UtilHelpers
{

    public static function randomString($lenght)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for ($i = 0; $i < $lenght; $i++) {
            $index = rand(0, strlen($chars) - 1);
            $str .= $chars[$index];
        }
        return $str;
    }

    public static function deleteImageAndFolder($filePath)
    {
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $dir = dirname($filePath);

        if (is_dir($dir)) {
            $files = scandir($dir);

            if (count($files) == 2) {
                rmdir($dir);
            }
        }
    }
}
