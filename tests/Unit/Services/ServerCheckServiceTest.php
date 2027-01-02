<?php

/**
 * webtrees: online genealogy
 * Copyright (C) 2026 webtrees development team
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace Fisharebest\Webtrees\Tests\Unit\Services;

use Fisharebest\Webtrees\Services\PhpService;
use Fisharebest\Webtrees\Services\ServerCheckService;
use Fisharebest\Webtrees\Site;
use Fisharebest\Webtrees\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

use function sys_get_temp_dir;

#[CoversClass(ServerCheckService::class)]
class ServerCheckServiceTest extends TestCase
{
    public function testMissingDataFolder(): void
    {
        Site::$preferences['INDEX_DIRECTORY'] = __FILE__ . '/missing&folder/';
        $service = new ServerCheckService(new PhpService());

        self::assertContains('The folder “' . __FILE__ . '/missing&amp;folder/” does not exist.', $service->serverErrors());
    }

    public function testWritableDataFolder(): void
    {
        Site::$preferences['INDEX_DIRECTORY'] = sys_get_temp_dir();
        $service = new ServerCheckService(new PhpService());

        self::assertSame([...$service->serverErrors(check_data_folders: false)], [...$service->serverErrors()]);
    }
}
