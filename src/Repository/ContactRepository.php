<?php

namespace App\Repository;

use App\Entity\Contact;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ContactRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contact::class);
    }

    // Retourne un QueryBuilder (pas les résultats directement)
    // KnpPaginator a besoin du QueryBuilder pour paginer lui-même
    public function findBySearchAndCategorie(?string $search, ?string $categorie)
    {
        $qb = $this->createQueryBuilder('c');

        // Filtre mot-clé : prénom OU nom OU email
        if ($search) {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('c.prenom', ':search'),
                    $qb->expr()->like('c.nom',    ':search'),
                    $qb->expr()->like('c.email',  ':search'),
                )
            )
            ->setParameter('search', '%' . $search . '%');
        }

        // Filtre catégorie
        if ($categorie) {
            $qb->andWhere('c.categorie = :categorie')
               ->setParameter('categorie', $categorie);
        }

        // Tri alphabétique par nom
        $qb->orderBy('c.nom', 'ASC');

        // On retourne le QueryBuilder, pas les résultats
        return $qb;
    }
}