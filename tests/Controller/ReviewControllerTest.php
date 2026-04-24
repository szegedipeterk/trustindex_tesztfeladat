<?php

namespace App\Tests\Controller;

use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\ReviewRepository;
use App\Tests\Factory\ReviewFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ReviewControllerTest extends WebTestCase
{
    public function testPagesAreUp(): void
    {
        $client = static::createClient();

        $client->request('GET', '/');
        self::assertResponseIsSuccessful();

        $client->request('GET', '/reviews');
        self::assertResponseIsSuccessful();

        $client->request('GET', '/companies');
        self::assertResponseIsSuccessful();
    }

    public function testStatisticsAndOrdering(): void
    {
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();
        $repository = $container->get(ReviewRepository::class);

        $em->createQuery('DELETE FROM App\Entity\Review')->execute();

        $aCompany = 'A Cég';
        $bCompany = 'B Cég';

        $reviews = [
            ReviewFactory::create($aCompany, 5, 'a@test.hu'),
            ReviewFactory::create($bCompany, 1, 'b1@test.hu'),
            ReviewFactory::create($bCompany, 3, 'b2@test.hu'),
        ];

        foreach ($reviews as $review) {
            $em->persist($review);
        }

        $em->flush();

        $stats = $repository->getCompanyStatsQuery(null)->getResult();

        self::assertCount(2, $stats);

        self::assertSame($aCompany, $stats[0]['companyName']);
        self::assertSame(5.0, (float) $stats[0]['avgRating']);

        self::assertSame($bCompany, $stats[1]['companyName']);
        self::assertSame(2.0, (float) $stats[1]['avgRating']);
        self::assertSame(2, (int) $stats[1]['reviewCount']);
    }

    public function testFormBadRatingValidation(): void
    {
        self::bootKernel();

        $formFactory = static::getContainer()->get('form.factory');

        $invalidRatings = [10, 0, -3, 2.2];

        foreach ($invalidRatings as $rating) {
            $form = $formFactory->create(ReviewType::class);
            $form->submit([
                'companyName' => 'Trustindex',
                'rating' => $rating,
                'authorEmail' => 'test@test.hu',
                'reviewText' => 'lorem ipsum',
            ]);

            self::assertFalse($form->isValid());
        }

        // missing rating
        $form = $formFactory->create(ReviewType::class);
        $form->submit([
            'companyName' => 'Trustindex',
            'authorEmail' => 'test@test.hu',
            'reviewText' => 'lorem ipsum',
        ]);

        self::assertFalse($form->isValid());
    }

    public function testFormBadEmailValidation(): void
    {
        self::bootKernel();

        $formFactory = static::getContainer()->get('form.factory');

        $invalidEmails = [
            'teszt@rossz',
            'tesztrosszemail',
        ];

        foreach ($invalidEmails as $email) {
            $form = $formFactory->create(ReviewType::class);
            $form->submit([
                'companyName' => 'Trustindex',
                'rating' => 5,
                'authorEmail' => $email,
                'reviewText' => 'lorem ipsum',
            ]);

            self::assertFalse($form->isValid());
        }

        // missing email
        $form = $formFactory->create(ReviewType::class);
        $form->submit([
            'companyName' => 'Trustindex',
            'rating' => 5,
            'reviewText' => 'lorem ipsum',
        ]);

        self::assertFalse($form->isValid());
    }

    public function testFormBadRequestValidation(): void
    {
        self::bootKernel();

        $formFactory = static::getContainer()->get('form.factory');

        $invalidCases = [
            [
                'rating' => 5,
                'reviewText' => 'lorem ipsum',
            ],
            [
                'companyName' => 'Trustindex',
                'authorEmail' => 'email@email.hu',
                'reviewText' => 'lorem ipsum',
            ],
            [
                'companyName' => 'Trustindex',
                'rating' => 5,
                'authorEmail' => 'email@email.hu',
            ],
        ];

        foreach ($invalidCases as $data) {
            $form = $formFactory->create(ReviewType::class);
            $form->submit($data);

            self::assertFalse($form->isValid());
        }
    }

    public function testFormSuccessValidation(): void
    {
        self::bootKernel();

        $formFactory = static::getContainer()->get('form.factory');

        $form = $formFactory->create(ReviewType::class);

        $form->submit([
            'companyName' => 'TrustIndex',
            'rating' => 5,
            'authorEmail' => 'test@test.hu',
            'reviewText' => 'Szuper!',
        ]);

        self::assertTrue($form->isValid());
    }
}
