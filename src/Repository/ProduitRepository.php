<?php

namespace App\Repository;

use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produit>
 *
 * @method Produit|null find($id, $lockMode = null, $lockVersion = null)
 * @method Produit|null findOneBy(array $criteria, array $orderBy = null)
 * @method Produit[]    findAll()
 * @method Produit[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProduitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produit::class);
    }

    /**
     * @return Produit[] Returns an array of Produit objects
     */
   // public function findByExampleField($value): array
    //{
       // return $this->createQueryBuilder('p')
         //   ->andWhere('p.exampleField = :val')
         //   ->setParameter('val', $value)
         //   ->orderBy('p.id', 'ASC')
          //  ->setMaxResults(10)
          //  ->getQuery()
          //  ->getResult();
   // }

   // public function findOneBySomeField($value): ?Produit
    //{
       // return $this->createQueryBuilder('p')
    //        ->andWhere('p.exampleField = :val')
     //       ->setParameter('val', $value)
      //      ->getQuery()
          //  ->getOneOrNullResult();
  // }

  public function trie()
    {
        return $this->createQueryBuilder('produit')
            ->orderBy('produit.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function trieDes()
    {
        return $this->createQueryBuilder('produit')
            ->orderBy('produit.nom', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findProduitByNom($description)
{
    $queryBuilder = $this->createQueryBuilder('c');

    if (!empty($description)) {
        // Perform a case-insensitive search by converting both the search query and the database field to lowercase
        $queryBuilder->where('LOWER(c.description) LIKE :description')
                     ->setParameter('description', '%' . strtolower($description) . '%');
    }

    return $queryBuilder->getQuery()->getResult();
}
}
