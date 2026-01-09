<?php

namespace Tests\Unit\Repository;

use Eccube\Tests\EccubeTestCase;
use Customize\Repository\CartRepository;
use Eccube\Entity\Cart;

class CartRepositoryTest extends EccubeTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // 追加：テストを始める前に、一度カートを全部削除してまっさらにする作業
        $this->entityManager->createQuery('DELETE FROM Eccube\Entity\Cart')->execute();
    }
    /**
     * @test
     */
    public function DBからカートの合計金額を取得できること()
    {
        // 準備 本物のEntityを作ってDBに保存する(※フリではない！)
        // カートオブジェクトを作る(まだメモリ上の存在)
        $Cart = new Cart();
        $Cart->setTotal(1500); // 合計金額 (※setTotalはエンティティ内でsetTotalPriceを呼ぶように定義されているのでOK)
        $Cart->setDeliveryFeeTotal(0); //送料(NOT NULLのため必須)

        // EC-CUBEの管理機能(EntityManager)を使ってDBに保存
        $this->entityManager->persist($Cart); // レジに持っていきスキャンする
        $this->entityManager->flush(); // 会計する(確定する)

        // 【実行】作成した CartRepository をコンテナから取り出す
        // ※ newではなく「システムから本物をもらう」のがポイント
        $cartRepository = static::getContainer()->get(CartRepository::class);

        $total = $cartRepository->getTotalPrice();

        // 【検証】DBから 1500 が返ってくるか
        $this->assertEquals(1500, $total);
    }
}