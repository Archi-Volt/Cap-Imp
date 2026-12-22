<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\DataFixtures\FunctionalTests;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\DBAL\Connection;
use App\Entity\Product;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class ProductFunctionalTestFixtures extends Fixture
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
            $this->connection = $connection;
    }

    public function load(ObjectManager $manager): void
    {
        $sqlFile = __DIR__.'/sql/ProductFunctionalTest.sql';
        $sql = file_get_contents($sqlFile);
        $this->connection->executeStatement($sql);
    }

}