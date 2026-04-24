<?php

namespace App\Tests\Unit;

use App\Entity\Review;
use PHPUnit\Framework\TestCase;

class ReviewTest extends TestCase
{
    public function testGravatarUrlIsGeneratedCorrectly(): void
    {
        $review = new Review();
        $review->setAuthorEmail('USER@example.com');

        $expectedHash = md5('user@example.com');
        $expectedUrl = sprintf(
            'https://www.gravatar.com/avatar/%s?s=80&d=identicon',
            $expectedHash
        );

        $this->assertSame($expectedUrl, $review->getGravatarUrl());
    }
}
