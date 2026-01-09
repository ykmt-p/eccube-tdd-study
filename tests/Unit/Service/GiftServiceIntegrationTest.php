<?php

namespace Tests\Unit\Service;

use Eccube\Tests\EccubeTestCase;
use Customize\Service\GiftService;
use Customize\Repository\CartRepository;
use Eccube\Entity\Cart;

class GiftServiceIntegrationTest extends EccubeTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // テスト前にカートの中身を削除しておく
        $this->entityManager->createQuery('DELETE FROM Eccube\Entity\Cart')->execute();
    }

    /**
     * @test
     */
    public function DBの合計金額からラッピング料を計算できること()
    {
        // 本物のDBに 1500円 をセット
        $Cart = new Cart();
        $Cart->setTotalPrice(1500);
        $Cart->setDeliveryFeeTotal(0);
        $this->entityManager->persist($Cart);
        $this->entityManager->flush();

        // 本物のリポジトリとサービスを用意
        $repo = static::getContainer()->get(CartRepository::class);
        $service = new GiftService($repo); // 本物のリポジトリを渡す！

        // 実行
        $fee = $service->getWrappingFee();

        // 検証（DBの1500円を見て、500円と答えるはず！）
        $this->assertEquals(500, $fee);
    }
}