<?php

namespace Eccube\Service;

class PointCalculator
{
    // 第2引数が省略されたら、自動的に「1(通常会員)」として扱う
    public function calculate($price, $rankId = 1)
    {
        if ($rankId === 2) {
            return floor($price * 0.05);
        } 
        return floor($price * 0.01);
    }
}
