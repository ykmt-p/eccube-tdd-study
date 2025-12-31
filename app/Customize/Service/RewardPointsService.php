<?php

namespace Customize\Service;

use Customize\Repository\OrderRepository;

class RewardPointsService
{
    private $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        // DI注入
        $this->orderRepository = $orderRepository;
    }

    /**
     * 会員種別によってポイント還元率を変えてポイントを計算する
     */
    public function calculatePoints($price, $type)
    {
        if ($type == 'type_a')
        {
            return ($price * 0.03);
        }
        return ($price * 0.01);
    }

    /**
     * 購入金額によって会員種別を与える
     */
    public function determineType($totalPrice)
    {
        if ($totalPrice >= 10000)
        {
            return 'type_a';
        }
        return 'type_b';
    }

    /**
     * 当月を含まない3ヶ月間の合計金額の算出
     */
    public function calculateTotalAmountWithinPeriod($orders, $currentDate)
    {
        // 判定期間を定義
        $startDate = $this->getCalculationStartDate($currentDate);
        $endDate = $this->getCalculationEndDate($currentDate);
        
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
    public function getPointByCustomerId($customerId, $currentPurchasePrice, \DateTime $currentDate = null)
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
     * 判定期間の開始日を取得する
     * (※外部から呼ばれる必要がない「内部の計算用」のため private にしている)
     */
    private function getCalculationStartDate($currentDate)
    {
        // まず今月の1日にしてから3ヶ月引く
        // 判定期間の「開始日（3ヶ月前の1日）」を作る
        $startDate = (clone $currentDate)
            ->modify('first day of this month')
            ->modify('-3 months')
            ->setTime(0, 0, 0);

        return $startDate;
    }

    /**
     * 判定期間の終了日を取得する
     * (※外部から呼ばれる必要がない「内部の計算用」のため private にしている)
     */
    private function getCalculationEndDate($currentDate)
    {
        // 判定期間の「終了日（前月の末日）」を作る
        $endDate = (clone $currentDate)
        ->modify('last day last month')
        ->setTime(23, 59, 59);

        return $endDate;
    }
}