<?php
/*
 * MagePulse
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MagePulse Proprietary EULA
 * that is bundled with this package in the file LICENSE.
 * It is also available through the world-wide-web at this URL:
 * https://magepulse.com/legal/magento-license/
 *
 * @category    MagePulse
 * @package     MagePulse_Modules
 * @copyright   Copyright (c) MagePulse (https://magepulse.com)
 * @license     https://magepulse.com/legal/magento-license/  MagePulse Proprietary EULA
 *
 */

declare(strict_types=1);

namespace MagePulse\Modules\Test\Unit\Model;

use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Module\Dir\Reader;
use Magento\Framework\Serialize\Serializer\Json;
use MagePulse\Modules\Model\ModuleMetaInfo;
use PHPUnit\Framework\TestCase;

class ModuleMetaInfoTest extends TestCase
{
    private function metaFor(string $composerJson)
    {
        $file = $this->createMock(File::class);
        $file->method('fileGetContents')->willReturn($composerJson);

        return (new ModuleMetaInfo($this->createMock(Reader::class), $file, new Json()))
            ->getModuleMeta('Vendor_Module');
    }

    public function testReturnsDecodedComposerJson(): void
    {
        $this->assertSame(['name' => 'vendor/module'], $this->metaFor('{"name":"vendor/module"}'));
    }

    public function testInvalidComposerJsonDoesNotThrow(): void
    {
        $this->assertSame('', $this->metaFor('{"name": "vendor/module",}'));
    }
}
