<?php

namespace Customize\Service;

class FizzBuzz
{
    public function convert(int $n): string
    {
        // 結果を格納する変数を定義
        $result = "";

        // 3の倍数だったら変数にFizzを追加
        if ($n % 3 === 0) {
            $result .= "Fizz";
        }

        // 5の倍数だったら変数にBuzzを追加
        if ($n % 5 === 0) {
            $result .= "Buzz";
        }

        // 3の倍数でも5の倍数でもなかったら、数字文字列としてそのまま返す
        if ($result === "") {
            $result = (string)$n;
        }

        return $result;
    }
}