<?php

namespace Tests\app\Customize\Service;

use PHPUnit\Framework\TestCase;
use Customize\Service\RewardPointsService;
use Customize\Repository\OrderRepository;

class RewardPointsServiceTest extends TestCase
{
    private $service;
    private $orderRepositoryMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orderRepositoryMock = $this->createMock(OrderRepository::class);
        $this->service = new RewardPointsService($this->orderRepositoryMock);

    }
    /**
     * @test
     */
    public function _1000円購入時に10ポイントを割り出すこと()
    {
        // 還元ポイントが0.01のため、10ポイントを割り出す
        $this->assertEquals(10, $this->service->calculatePoints(1000, 'type_b'));
    }

    /**
     * @test
     */
    public function _3000円購入時に30ポイントを割り出すこと()
    {
        $this->assertEquals(30, $this->service->calculatePoints(3000, 'type_b'));
    }

    /**
     * @test
     */
    public function 会員タイプaが1000円購入時に30ポイントを割り出すこと()
    {
        $this->assertEquals(30, $this->service->calculatePoints(1000, 'type_a'));
    }

    /**
     * @test
     */
    public function _10000円購入時はタイプAを返すこと()
    {
        $this->assertEquals('type_a', $this->service->determineType(10000));
    }

        /**
     * @test
     */
    public function _10000円未満購入時はタイプBを返すこと()
    {
        $this->assertEquals('type_b', $this->service->determineType(9000));
    }

    /**
     * @test
     */
    public function _9999円購入時はタイプBを返すこと()
    {
        $this->assertEquals('type_b', $this->service->determineType(9999));
    }

    /**
     * @test
     */
    public function _12月時点で9月〜11月の注文合計が10000円になること()
    {
        $orders = [
            ['price' => 5000, 'date' => '2025-09-01'],
            ['price' => 3000, 'date' => '2025-10-01'],
            ['price' => 2000, 'date' => '2025-11-30'],
        ];
        // 基準日を2025年12月31日に設定
        $currentDate = new \DateTime('2025-12-31');
        $total = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
        $this->assertEquals(10000, $total);
    }

    /**
     * @test
     * (※※※※※不要になったが、記録のために残しています※※※)
     */
    // public function _3ヶ月間の購入金額に応じて会員種別に応じたポイントを出すこと()
    // {
    //     // 12/31時点で、過去3ヶ月に合計10000円買っている人が、今回1000円買った場合、30ポイントを付与すること
    //     $orders = [
    //         ['price' => 5000, 'date' => '2025-09-01'],
    //         ['price' => 3000, 'date' => '2025-10-01'],
    //         ['price' => 2000, 'date' => '2025-11-30'],
    //     ];

    //     // 基準日を2025年12月31日に設定
    //     $currentDate = new \DateTime('2025-12-31');
    //     // 本日の購入金額1000円を定義
    //     $currentPurchasePrice = 1000;
    //     $totalAmount = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
    //     $type = $this->service->determineType($totalAmount);
    //     $points = $this->service->calculatePoints($currentPurchasePrice, $type);
    //     $this->assertEquals(30, $points);
    // }

    /**
     * @test
     */
    public function 会員IDを指定して過去の注文履歴からポイントを算出できること()
    {
        // モックを教育する（会員1番がきたら、この配列を返してねと教える）
        $orders = [
            ['price' => 5000, 'date' => '2025-09-01'],
            ['price' => 5000, 'date' => '2025-11-30']
        ];
        $this->orderRepositoryMock
            ->method('findByCustomerId')
            ->with(1) // 引数に「1」が渡されることを期待
            ->willReturn($orders);

        $currentDate = new \DateTime('2025-12-31');

        // 実行（引数は ID と 今回の購入額 と 基準日 ）
        $points = $this->service->getPointByCustomerId(1, 1000, $currentDate);

        // 検証
        $this->assertEquals(30, $points);
    }

    /**
     * @test
     */
    public function 判定期間の境界値テスト_8月末は対象外で9月1日は対象内であること()
    {
        $orders = [
            ['price' => 1000, 'date' => '2025-08-31'],
            ['price' => 1000, 'date' => '2025-09-01']
        ];
        $currentDate = new \DateTime('2025-12-31');
        $total = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
        $this->assertEquals(1000, $total);
    }

        /**
     * @test
     */
    public function 判定期間の境界値テスト_11月末は対象内で12月31日は対象外であること()
    {
        $orders = [
            ['price' => 1000, 'date' => '2025-11-30'],
            ['price' => 1000, 'date' => '2025-12-31']
        ];
        $currentDate = new \DateTime('2025-12-31');
        $total = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
        $this->assertEquals(1000, $total);
    }

    /**
     * @test
     */
    public function 注文が1件もない場合は合計0円となりタイプBと判断すること()
    {
        $orders = [];
        $currentDate = new \DateTime('2025-12-31');
        $total = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
        $this->assertEquals(0, $total);

        $this->assertEquals('type_b', $this->service->determineType($total));
    }

    /**
     * @test
     */
    public function 注文データに時刻が含まれていても正しく判定できること()
    {
        $orders = [
            ['price' => 1000, 'date' => '2025-11-30 23:59:59'],
            ['price' => 1000, 'date' => '2025-09-30 00:00:00']
        ];
        $currentDate = new \DateTime('2025-12-31');
        $total = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
        $this->assertEquals(2000, $total);
    }

    /**
     * @test
     */
    public function 基準日が1月1日で年跨ぎの場合でも前年の注文が正しく合算されること()
    {
        $orders = [
            ['price' => 1000, 'date' => '2025-11-30'],
            ['price' => 1000, 'date' => '2025-12-30']
        ];
        $currentDate = new \DateTime('2026-01-01');
        $total = $this->service->calculateTotalAmountWithinPeriod($orders, $currentDate);
        $this->assertEquals(2000, $total);
    }
}