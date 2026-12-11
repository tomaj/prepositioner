<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class FinalClassesTest extends TestCase
{
    public function testEveryConcreteClassInSrcIsFinal(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(__DIR__ . '/../src/Prepositioner', \FilesystemIterator::SKIP_DOTS));
        $checked = 0;
        foreach ($files as $file) {
            self::assertInstanceOf(\SplFileInfo::class, $file);
            $relative = substr($file->getPathname(), strlen(__DIR__ . '/../src/Prepositioner/'), -4);
            $class = 'Tomaj\\Prepositioner\\' . str_replace('/', '\\', $relative);
            self::assertTrue(class_exists($class) || interface_exists($class) || enum_exists($class), $class);
            $reflection = new \ReflectionClass($class);
            if ($reflection->isInterface() || $reflection->isEnum()) {
                continue;
            }
            self::assertTrue($reflection->isFinal(), "{$class} must be final");
            $checked++;
        }
        self::assertGreaterThanOrEqual(8, $checked);
    }
}
