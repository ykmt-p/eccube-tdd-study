<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class CartTest extends TestCase
{
    private $cart;

    // 各テストの前に、新しいからのカートを準備する
    public function setUp():void
    {
        $this->cart = new \Customize\Entity\Cart();
    }

    /**
     * @test
     */
    public function _カート作成時は合計金額が0円であること()
    {
        // 検証：0であることを確認する
        $this->assertEquals(0, $this->cart->getTotalPrice());
    }

    /**
     * @test
     */
    public function _100円の商品を1つ入れたら合計金額が100円になること()
    {
        // 実行：100円の商品を追加する
        $this->cart->addItem(100);
        // 検証：100円になることを確認する
        $this->assertEquals(100, $this->cart->getTotalPrice());
    }

    /**
     * @test
     */
    public function _100円と200円の商品を入れたら合計金額が300円になること()
    {
        // 100円商品追加
        $this->cart->addItem(100);
        // 200円商品追加
        $this->cart->additem(200);
        // 合計金額300円になっているか確認
        $this->assertEquals(300, $this->cart->getTotalPrice());
    }
    /**
     * @test
     */
    public function _100円の商品を2個入れたら、合計金額が200円になること()
    {
        // 100円商品を2個追加
        $this->cart->addItem(100, 2);
        // 合計金額が200円になっているか確認
        $this->assertEquals(200, $this->cart->getTotalPrice());
    }

    /**
     * @test
     */
    public function _100円の商品を入れたら税込み合計金額が110円になること()
    {
        // 100円商品を入れる
        $this->cart->addItem(100);
        // 税込み金額(10%)を取得する新しいメソッドを呼び出す
        $totalPriceWithTax = $this->cart->getTotalPriceWithTax();
        // 110円になることを確認
        $this->assertEquals(110, $totalPriceWithTax);
    }

    /**
     * @test
     */
    public function _1円の商品を3個入れたら、合計金額が3円になること()
    {
        // 1円商品を3個追加
        $this->cart->addItem(1, 3);

        // 3円 * 1.1 = 3.3円となり、切り捨てなら税込み金額が3円になるはず
        $totalPriceWithTax = $this->cart->getTotalPriceWithTax();

        // 3円になることを確認
        $this->assertEquals(3, $totalPriceWithTax);
    }

    /**
     * @test
     */
    public function _8パーセントの税率を指定した場合に正しく計算されること()
    {
        // 1000円の商品を入れる
        $this->cart->addItem(1000);
        // 引数に1.08を指定する
        $totalWithTax8 = $this->cart->getTotalPriceWithTax(1.08);
        // 1080円になること
        $this->assertEquals(1080,$totalWithTax8);
    }
}