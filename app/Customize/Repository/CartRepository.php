<?php

namespace Customize\Repository;

use Eccube\Entity\cart;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 *  カートのDB操作を担当するクラス
 *  CartRepository
 *  ServiceEntityRepositoryを継承することで、DB操作の強力な機能が使える
 */
class CartRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        //親クラスに、このリポジトリがCartエンティティを担当することを伝える
        parent::__construct($registry, Cart::class);
    }

    /**
     * DB内の全てのカートの合計金額を合算して返す
     */
    public function getTotalPrice(): int
    {
        // QueryBuilderを使って「SELECT SUM(total) FROM dtb_cart」を組み立てる
        $qb = $this->createQueryBuilder('c')
            ->select('SUM(c.total_price)');

        $result = $qb->getQuery()->getSingleScalarResult();

        return (int) ($result ?: 0);
    }
}