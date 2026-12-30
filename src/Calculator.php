<?php
declare(strict_types=1);
namespace WhiteDoe\PetUrnCapacity;
final class Calculator {
    public static function recommendedCubicInches(float $weightKg, bool $aquamation = false): int {
        $lbs = max(0.1, $weightKg) * 2.2046226218;
        $rec = (int) ceil($lbs * 1.10 + 3.0);
        return $aquamation ? (int) ceil($rec * 1.18) : $rec;
    }
}
