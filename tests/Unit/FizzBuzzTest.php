<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class FizzBuzzTest extends TestCase
{
    private $fizzBuzz;

    // 各テストの前に実行される準備
    protected function setUp(): void
    {
        $this->fizzBuzz = new \Customize\Service\FizzBuzz();
    }

    /**
     * @test
     */
    public function _1を渡すと文字列の1を返す()
    {
        $this->assertEquals("1", $this->fizzBuzz->convert(1));
    }

    /**
     * @test
     */
    public function _2を渡すと文字列の2を返す()
    {
        $this->assertEquals("2", $this->fizzBuzz->convert(2));
    }

    /**
     * @test
     */
    public function _3を渡すと文字列のFizzを返す()
    {
        $this->assertEquals("Fizz", $this->fizzBuzz->convert(3));
    }

    /**
     * @test
     */
    public function _5を渡すと文字列のBuzzを返す()
    {
        $this->assertEquals("Buzz", $this->fizzBuzz->convert(5));
    }

    /**
     * @test
     */
    public function _15を渡すと文字列のFizzBuzzを返す()
    {
        $this->assertEquals("FizzBuzz", $this->fizzBuzz->convert(15));
    }
}