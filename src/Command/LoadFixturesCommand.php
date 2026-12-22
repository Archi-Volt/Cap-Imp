<?php
// SPDX-License-Identifier: AGPL-3.0-or-later
// src/Command/LoadFixturesCommand.php

namespace App\Command;

use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\Loader;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class LoadFixturesCommand extends Command
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        parent::__construct();
    }

    protected function configure():void
    {
        $this->setName('app:load-functional-fixtures');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $loader = new Loader();
        $fixture = new \App\DataFixtures\FunctionalTests\ProductFunctionalTestFixtures($this->entityManager->getConnection());
        $loader->addFixture($fixture);

        $executor = new ORMExecutor($this->entityManager,  new ORMPurger());
        $executor->execute($loader->getFixtures(), append:true); #append:true the tables are not purged

        $output->writeln('<info>Functional fixtures loaded</info>');
        return Command::SUCCESS;
    }
}