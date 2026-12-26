<?php
/*
 * Fusio - Self-Hosted API Management for Builders.
 * For the current version and information visit <https://www.fusio-project.org/>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace Fusio\Adapter\Beanstalk\Tests\Connection;

use Fusio\Adapter\Beanstalk\Connection\Beanstalk;
use Fusio\Adapter\Beanstalk\Tests\BeanstalkTestCase;
use Fusio\Engine\Parameters;
use Pheanstalk\Pheanstalk;

/**
 * BeanstalkTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class BeanstalkTest extends BeanstalkTestCase
{
    public function testGetConnection(): void
    {
        /** @var Beanstalk $connectionFactory */
        $connectionFactory = $this->getConnectionFactory()->factory(Beanstalk::class);

        $config = new Parameters([
            'host' => '127.0.0.1',
        ]);

        $connection = $connectionFactory->getConnection($config);

        $this->assertInstanceOf(Pheanstalk::class, $connection);
    }


    public function testPing(): void
    {
        /** @var Beanstalk $connectionFactory */
        $connectionFactory = $this->getConnectionFactory()->factory(Beanstalk::class);

        $config = new Parameters([
            'host' => '127.0.0.1',
        ]);

        $connection = $connectionFactory->getConnection($config);

        $this->assertTrue($connectionFactory->ping($connection));
    }
}
