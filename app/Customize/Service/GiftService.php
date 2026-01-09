<?php

namespace Customize\Service;

use Customize\Repository\CartRepository;

class GiftService
{
    private $cartRepository;

    public function __construct(CartRepository $cartRepository)
    {
        // DI注入
        $this->cartRepository = $cartRepository;
    }

    public function getWrappingFee(): int
    {
        $total = $this->cartRepository->getTotalPrice();

        // ここで例外「Exception」を投げる
        if ($total < 0) {
            throw new \InvalidArgumentException('合計金額がマイナスになることはありません');
        }

        // 5000円以上なら無料、未満なら500円
        if ($total >= 5000) {
            return 0;
        }

        return 500;
    }
}