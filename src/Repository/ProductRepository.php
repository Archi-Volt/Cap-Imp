<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\ResultSetMappingBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    // requête SQL native car PostgreSQL est nécessaire (regexp_split_to_table)
    public function findByConceptsRgpd(array $concepts): array
    {
        $entityManager = $this->getEntityManager();
        $connection = $entityManager->getConnection();
        $platform = $connection->getDatabasePlatform();
        
        // For SQLite, use a simpler approach that may not be as precise
        // but will work with SQLite's limited JSON/string functions
        if ($platform->getName() === 'sqlite') {
            // SQLite doesn't support regexp_split_to_table, so we use LIKE with wildcards
            // This is a fallback that may have false positives but works for basic cases
            $queryBuilder = $this->createQueryBuilder('p');
            $orX = $queryBuilder->expr()->orX();
            foreach ($concepts as $concept) {
                $orX->add($queryBuilder->expr()->like('p.concepts', $queryBuilder->expr()->literal("%{$concept}%")));
            }
            $queryBuilder->where($orX);
            return $queryBuilder->getQuery()->getResult();
        }
        
        // PostgreSQL version with proper JSON/array handling
        $rsm = new ResultSetMappingBuilder($entityManager);
        $rsm->addRootEntityFromClassMetadata('App\Entity\Product', 'p');

        // requête SQL native PostgreSQL avec paramètre sécurisé
        // découpe le champ concepts (JSON stocké en texte) et filtre par valeur
        $sql = "SELECT p.* FROM product p
                WHERE EXISTS (
                SELECT 1
                FROM regexp_split_to_table(p.concepts::text, ',') AS concept
                WHERE TRIM(concept, ' {}' || chr(34) || chr(91) || chr(93) || chr(92) || chr(10) || chr(13)) 
                    IN (:concepts)
        )";

        $query = $entityManager->createNativeQuery($sql, $rsm);
        $query->setParameter('concepts', $concepts);

        return $query->getResult();
    }

    // Retourne les produits filtrés et paginés selon les paramètres reçus
    // Les filtres sont optionnels : si null, la clause WHERE correspondante est ignorée
    public function findByFiltres(?string $valide, ?string $domaine, ?string $nature, int $page, int $limit): array
    {
        $queryBuilder = $this->createQueryBuilder('p');
        // filtre sur le champ valide (converti en booléen)
        if ($valide !== null) {
            $queryBuilder
                ->andWhere('p.valide = :valide')
                ->setParameter('valide', filter_var($valide, FILTER_VALIDATE_BOOLEAN));
        }

        if ($domaine !== null) {
            $queryBuilder
                ->andWhere('p.domaine = :domaine')
                ->setParameter('domaine', $domaine);
        }

        if ($nature !== null) {
            $queryBuilder
                ->andWhere('p.nature = :nature')
                ->setParameter('nature', $nature);
        }
        // pagination : OFFSET = limit * page, LIMIT = limit
        $queryBuilder
            ->setFirstResult($limit * $page)
            ->setMaxResults($limit);


        return $queryBuilder->getQuery()->getResult();
    }

    public function findBySearchFilters(?string $search, ?string $extended, ?string $rankingMin, ?string $nature, ?string $domaine, ?string $valide, ?string $libreService)
    {
        $queryBuilder = $this->createQueryBuilder('product');

        if ($search !== null) {
            $queryBuilder
                // utilisation de LOWER() des deux côtés pour rendre la comparaison insensible à la casse
                ->andWhere('LOWER(product.productName) LIKE LOWER(:search)')
                ->setParameter('search', '%' . $search . '%');
        }

        // --- Recherche étendue (description, instructions, etc.) ---
        if ($extended !== null && $extended !== '' && $search !== null) {
            $queryBuilder->andWhere('(
                LOWER(product.productDescription) LIKE LOWER(:searchDesc) OR
                LOWER(product.productInstructions) LIKE LOWER(:searchInstr) OR
                LOWER(product.productTermsofuse) LIKE LOWER(:searchTerms)
            )')
            ->setParameter('searchDesc', '%' . $search . '%')
            ->setParameter('searchInstr', '%' . $search . '%')
            ->setParameter('searchTerms', '%' . $search . '%');
        }

        if ($rankingMin !== null && $rankingMin !== '') {
            $queryBuilder
                ->andWhere('product.ranking >= :rankingMin')
                ->setParameter('rankingMin', $rankingMin);
        }

        if ($nature !== null && $nature !== '') {
            $queryBuilder
                ->andWhere('product.nature = :nature')
                ->setParameter('nature', $nature);
        }

        if ($domaine !== null && $domaine !== '') {
            $queryBuilder
                ->andWhere('product.domaine = :domaine')
                ->setParameter('domaine', $domaine);
        }

        // --- Filtre par validité ---
        if ($valide !== null  && $valide !== ''){
            $queryBuilder->andWhere('product.valide = :valide')
                ->setParameter('valide', (bool) $valide);
        }

    // --- Filtre par service libre (URL) ---
        if ($libreService !== null  && $libreService !== '') {
            if ($libreService == 1) {
                $queryBuilder->andWhere('product.url IS NOT NULL AND product.url != :emptyUrl');
            } else {
                $queryBuilder->andWhere('product.url IS NULL OR product.url = :emptyUrl');
            }
            $queryBuilder->setParameter('emptyUrl', '');
        }

        return($queryBuilder->getQuery()->getResult());

    }
}