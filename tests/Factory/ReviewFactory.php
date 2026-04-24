<?php

namespace App\Tests\Factory;

use App\Entity\Review;
use Faker\Factory as FakerFactory;
use Faker\Generator;

class ReviewFactory
{
    private static ?Generator $faker = null;

    private static function faker(): Generator
    {
        if (null === self::$faker) {
            self::$faker = FakerFactory::create('hu_HU');
        }

        return self::$faker;
    }

    public static function create(
        string $company = 'Default Company',
        int $rating = 5,
        ?string $email = null,
    ): Review {
        $faker = self::faker();

        return (new Review())
            ->setCompanyName($company)
            ->setRating($rating)
            ->setReviewText($faker->sentence())
            ->setAuthorEmail($email ?? $faker->safeEmail());
    }
}
