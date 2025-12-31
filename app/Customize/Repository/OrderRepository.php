<?php

namespace Customize\Repository;

use Eccube\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    /**
     * 会員IDから過去の注文履歴(金額と日付)を配列で取得する
     */
    public function findByCustomerId($customerId)
    {
        // QueryBuilder を使ってデータを'取得
        $qb = $this->createQueryBuilder('o')
            ->select('o.total as price, o.order_date as date') //Service側が期待するキー名に合わせる
            ->where('o.Customer = :customer') //「:customer」は後でcustomerIDを入れるための空き箱を作っている、SQLで攻撃されることを防ぐため
            ->andWhere('o.OrderStatus != :cancel') // キャンセルなどは除外するのが一般的
            ->setParameter('customer', $customerId)
            ->setParameter('cancel', 3); //※3はEC-CUBEのデフォの「キャンセル」IDのため適宜調整
        return $qb->getQuery()->getResult();
    }
}