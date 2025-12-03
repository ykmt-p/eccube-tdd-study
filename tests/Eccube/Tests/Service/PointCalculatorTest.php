<?php

/*
 * This file is part of EC-CUBE
 *
 * Copyright(c) EC-CUBE CO.,LTD. All Rights Reserved.
 *
 * http://www.ec-cube.co.jp/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Eccube\Tests\Service;

use Eccube\Service\PointCalculator;
use PHPUnit\Framework\TestCase;

/**
 * PointCalculator test cases.
 */
class PointCalculatorTest extends TestCase
{
    /**
     * @test
     *  通常会員(rank=1)は価格の1パーセントがポイントとして計算される
     */
    public function 通常会員は価格の1パーセントがポイントとして計算される()
    {
        // 1. 準備
        $calculator = new PointCalculator();

        // 2. 実行
        $result = $calculator->calculate(1000);

        // 3. 検証
        // 1000円の1%は10ポイント
        $this->assertEquals(10, $result);
    }

    /**
     * @test
     * VIP会員(rank=2)は価格の5パーセントがポイントとして計算される
     */
    public function VIP会員は価格の5パーセントがポイントとして計算される()
    {
        // 1. 準備
        $calculator = new PointCalculator();

        // 2. 実行
        $result = $calculator->calculate(1000, 2);

        // 3. 検証
        // 1000円の5%は50ポイント
        $this->assertEquals(50, $result);
    }

}

