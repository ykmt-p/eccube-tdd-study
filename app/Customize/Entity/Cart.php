<?php

namespace Customize\Entity_Backup;

class Cart
{
    // これはプロパティ（変数）
    private $totalPrice = 0;

    /**
     * 商品をカートに追加する
     */
    public function addItem(int $price, int $quantity = 1): void
    {
        $this->totalPrice += ($price * $quantity);
    }

    /**
     * 合計金額を返す（メソッド）
     */
    public function getTotalPrice(): int
    {
        return $this->totalPrice;
    }

    /**
     * 税込み金額を返す（メソッド）
     * @param float $taxRate 税率 (デフォルトは1.1)
     */
    public function getTotalPriceWithTax(float $taxRate = 1.1): int
    {
        // 1.1という生数字を$taxRateという「名前」に変えるだけで意味が明確になり柔軟性も生まれる
        return (int) floor($this->getTotalPrice() * $taxRate);
    }
}