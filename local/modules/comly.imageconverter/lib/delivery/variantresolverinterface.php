<?php

namespace Comly\ImageConverter\Delivery;

use Comly\ImageConverter\Domain\TargetFormat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

interface VariantResolverInterface
{
    /**
     * @param string $sourcePath декодированный путь от корня сайта
     * @return TargetFormat|null формат готового актуального варианта
     */
    public function resolve(string $sourcePath): ?TargetFormat;
}
