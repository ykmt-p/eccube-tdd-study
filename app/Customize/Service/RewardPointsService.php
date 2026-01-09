<?php

namespace Customize\Service;

use Customize\Repository\OrderRepository;

class RewardPointsService
{
    // 定数として定義することで、何を表す数字・文字列かを明確にする
    const RANK_THRESHOLD_AMOUNT = 10000;
    const TYPE_A = 'type_a';
    const TYPE_B = 'type_b';
    const RATE_TYPE_A = 0.03;
    const RATE_TYPE_B = 0.01;

    private $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        // DI注入
        $this->orderRepository = $orderRepository;
    }

    /**
     * 会員種別によってポイント還元率を変えてポイントを計算する
     */
    public function calculatePoints(int $price, $type)
    {
        $rate = ($type === self::TYPE_A) ? self::RATE_TYPE_A : self::RATE_TYPE_B;
        return $price * $rate;
    }

    /**
     * 購入金額によって会員種別を与える
     */
    public function determineType(int $totalPrice)
    {
        return ($totalPrice >= self::RANK_THRESHOLD_AMOUNT) ? self::TYPE_A : self::TYPE_B;
    }

    /**
     * 当月を含まない3ヶ月間の合計金額の算出
     */
    public function calculateTotalAmountWithinPeriod(array $orders, \DateTime $currentDate): int
    {
        // 判定期間を定義
        $startDate = $this->getCalculationStartDate($currentDate);
        $endDate = $this->getCalculationEndDate($currentDate);

        // 【デバッグ用：テスト実行時にコンソールに表示されます】
        // echo "\nDEBUG: Start=" . $startDate->format('Y-m-d H:i:s');
        // echo "\nDEBUG: End=" . $endDate->format('Y-m-d H:i:s') . "\n";

        $total = 0;
        // ループで期間内の注文を合算する
        foreach ($orders as $order) {
            $orderDate = new \DateTime($order['date']);
            if ($orderDate >= $startDate && $orderDate <= $endDate) {
                $total += $order['price'];
            }
        }

        return $total;
    }

    /**
     * 会員IDで購入履歴を取得し付与ポイントを算出する
     */
    public function getPointByCustomerId(int $customerId, int $currentPurchasePrice, ?\DateTime $currentDate = null): int
    {
        // テストの安定のために、日付が渡されなければ「今」を使う
        $currentDate = $currentDate ?: new \DateTime();

        // Repositoryを使って注文履歴を取得
        // (※OrderRepositoryにfindByCustomerIdメソッドが定義されている必要がある)
        $orders = $this->orderRepository->findByCustomerId($customerId);

        // 過去3ヶ月の合計金額を算出
        $totalAmount = $this->calculateTotalAmountWithinPeriod($orders, $currentDate);

        // 会員タイプを判定
        $type = $this->determineType($totalAmount);

        // 今回の購入金額に対するポイントを計算して返す
        return $this->calculatePoints($currentPurchasePrice, $type);
    }

    /**
     * 判定期間の開始日を取得する「開始日（3ヶ月前の1日 00:00:00）」
     * (※外部から呼ばれる必要がない「内部の計算用」のため private にしている)
     */
    private function getCalculationStartDate(\DateTime $currentDate): \DateTime
    {
        // クローンして副作用を防ぐ
        // まず今月の1日にしてから3ヶ月引く
        // 今月の1日は確実に存在するため(逆に終わりの日は月によってまちまち)
        return (clone $currentDate)
            ->modify('first day of this month')
            ->modify('-3 months')
            ->setTime(0, 0, 0);
    }

    /**
     * 判定期間の終了日を取得する「終了日(前月の末日 23:59:59)」
     * (※外部から呼ばれる必要がない「内部の計算用」のため private にしている)
     */
    private function getCalculationEndDate(\DateTime $currentDate): \DateTime
    {
        // 今月の1日の 00:00:00 を取得(今月の1日は確実に存在するため(逆に終わりの日は月によってまちまち))
        // その 1秒前 が「前月の末日 23:59:59」になる(閏年にも対応)
        return (clone $currentDate)
            ->modify('first day of this month')
            ->setTime(0, 0, 0)
            ->modify('-1 second');
    }
}