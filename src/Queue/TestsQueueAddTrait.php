<?php

namespace Liuggio\Fastest\Queue;

use Doctrine\Common\Collections\ArrayCollection;

// Composer loads this bootstrap via autoload.files in composer.json.
// The lazy autoloader selects the trait for the installed ArrayCollection::add() signature.
// Both variants live under compat/, outside the PSR-4 roots, so Composer and PHPStan
// don't discover two definitions of the same trait.
spl_autoload_register(static function (string $class): void {
    if (TestsQueueAddTrait::class !== $class) {
        return;
    }

    $addReturnType = (new \ReflectionMethod(ArrayCollection::class, 'add'))->getReturnType();

    if ($addReturnType instanceof \ReflectionNamedType && 'void' === $addReturnType->getName()) {
        require_once __DIR__ . '/../../compat/TestsQueueVoidAddTrait.php';
    } else {
        require_once __DIR__ . '/../../compat/TestsQueueLegacyAddTrait.php';
    }
}, true, true);
