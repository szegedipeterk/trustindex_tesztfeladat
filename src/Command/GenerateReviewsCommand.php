<?php

namespace App\Command;

use App\Entity\Review;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Factory;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-reviews',
    description: 'Generál megadott mennyiségű véleményt random adatokkal.',
)]
class GenerateReviewsCommand extends Command
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('count', InputArgument::OPTIONAL, 'Hány véleményt generáljunk?');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $count = (int) $input->getArgument('count');

        $faker = Factory::create('hu_HU');

        if ($count <= 0) {
            $io->error('Kérlek, adj meg egy 0-nál nagyobb számot!');

            return Command::FAILURE;
        }

        $companyCount = max(3, (int) ($count * 0.1));
        $companies = [];
        for ($i = 0; $i < $companyCount; ++$i) {
            $companies[] = $faker->company();
        }

        $io->progressStart($count);

        for ($i = 1; $i <= $count; ++$i) {
            $review = new Review();
            $review->setCompanyName($companies[array_rand($companies)]);
            $review->setRating($faker->numberBetween(1, 5));
            $review->setReviewText($faker->realText(200));
            $review->setAuthorEmail($faker->safeEmail());

            $this->entityManager->persist($review);

            if (($i % 50) === 0) {
                $this->entityManager->flush();
                $this->entityManager->clear();
            }

            $io->progressAdvance();
        }

        $this->entityManager->flush();
        $io->progressFinish();

        $io->success(sprintf('Sikeresen generálva %d vélemény a Faker segítségével.', $count));

        return Command::SUCCESS;
    }
}
