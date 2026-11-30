<?php
namespace App\Modules\MenuCategory\Enums;

enum MenuCategoryTypeEnum: int
{
    case FOOD = 1;
    case BEVERAGE = 2;

    public function isBeverage(): bool
    {
        return $this == self::BEVERAGE;
    }
}