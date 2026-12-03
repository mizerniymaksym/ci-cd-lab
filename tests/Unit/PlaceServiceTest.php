<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\PlaceService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PlaceServiceTest extends TestCase
{
    private PlaceService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new PlaceService;
    }

    public function test_calculates_distance_between_ivano_frankivsk_and_lviv(): void
    {
        $distance = $this->service->distanceKm(48.9226, 24.7111, 49.8419, 24.0315);

        $this->assertSame(113.44, $distance);
    }

    public function test_distance_to_the_same_point_is_zero(): void
    {
        $this->assertSame(0.0, $this->service->distanceKm(48.9226, 24.7111, 48.9226, 24.7111));
    }

    public function test_one_degree_of_longitude_on_equator_is_about_111_km(): void
    {
        $this->assertSame(111.19, $this->service->distanceKm(0.0, 0.0, 0.0, 1.0));
    }

    public function test_distance_is_symmetric(): void
    {
        $there = $this->service->distanceKm(48.9226, 24.7111, 49.8419, 24.0315);
        $back = $this->service->distanceKm(49.8419, 24.0315, 48.9226, 24.7111);

        $this->assertSame($there, $back);
    }

    public function test_throws_exception_for_invalid_latitude(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Широта');

        $this->service->distanceKm(95.0, 24.7111, 49.8419, 24.0315);
    }

    public function test_throws_exception_for_invalid_longitude(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Довгота');

        $this->service->distanceKm(48.9226, 200.0, 49.8419, 24.0315);
    }
}
