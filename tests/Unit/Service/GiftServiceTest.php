<?php

namespace Tests\Unit\Service;

use Customize\Service\GiftService;
use Customize\Repository\CartRepository;
use PHPUnit\Framework\TestCase;

class GiftServiceTest extends TestCase
{
    private $cartRepositoryMock;
    private $service;

    /**
     * 各テストメソッドが実行される前に毎回呼ばれる
     */
    protected function setUp(): void
    {
        parent::setUp(); // 親クラスのsetUpを呼ぶのがお作法 (ないと、親クラスのsetUpは実行せず上書きしてしまうため)
        // 1. モックを作成してプロパティに保存
        $this->cartRepositoryMock = $this->createMock(CartRepository::class);
        // 2. そのモックを注入したサービスを準備
        $this->service = new GiftService($this->cartRepositoryMock);
    }

    /**
     * テストデータのセットを返すメソッド
     * [合計金額, ラッピング料, 例外クラス]
     */
    public function giftPriceProvider(): array
    {
        return [
            '5000円未満' => [3000, 500, null],
            '5000円丁度' => [5000, 0, null],
            '境界値(4999円)' => [4999, 500, null],
            '高額商品' => [10000, 0, null], //データ追加も1行で済む(メリット)
            '何も買っていない' => [0, 500, null], // 仕様上、5000円未満なので500円になるはず
            'マイナスの金額がきたら？' => [-500, null, \InvalidArgumentException::class], // 例外クラスのため、3つ目のデータとして期待する例外クラスを追加
        ];
    }

    /**
     * @test
     * @dataProvider giftPriceProvider
     */
    public function ラッピング料が正しく計算されること($totalPrice, $expectedFee, $expectedException)
    {
        // もし例外が期待されているなら、先に宣言する
        if ($expectedException) {
            $this->expectException($expectedException);
        }

        // $totalPrice と $expectedFee はProvider から順番に渡される
        $this->cartRepositoryMock->method('getTotalPrice')->willReturn($totalPrice);
        $fee = $this->service->getWrappingFee();

        // 例外が期待されていない場合のみ、戻り値をチェックする
        if (!$expectedException) {
            $this->assertEquals($expectedFee, $fee);
        }
    }

    /**
     * @test
     */
    public function マイナスの金額が渡されたら例外を投げること()
    {
        // これから「InvalidArgumentException」というエラーが出るはずだぞ と宣言する
        $this->expectException(\InvalidArgumentException::class);

        // モックに -1 を返させる
        $this->cartRepositoryMock->method('getTotalPrice')->willReturn(-1);

        // 実行 (ここで例外が発生し、PHPUnitがそれをキャッチして「合格」にしてくれる）
        $this->service->getWrappingFee();
    }
}