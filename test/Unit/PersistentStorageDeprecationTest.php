<?php

/**
 * @copyright Copyright (c) 2020-2021 Afterpay Corporate Services Pty Ltd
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

namespace Afterpay\SDK\Test\Unit;

require_once __DIR__ . '/../autoload.php';

use PHPUnit\Framework\TestCase;

class PersistentStorageDeprecationTest extends TestCase
{
    /**
     * @var array $deprecations
     */
    private $deprecations = [];

    /**
     * @var array $configSnapshot
     */
    private $configSnapshot;

    /**
     * Config and PersistentStorage hold static state. Snapshot it here and restore it in tearDown,
     * so these tests can't leak MySQL or callback settings into other tests.
     *
     * Private statics are reached through scope-bound closures rather than Reflection,
     * because ReflectionProperty::setAccessible() is deprecated as of PHP 8.5.
     *
     * Hooked via the before/after annotations rather than setUp()/tearDown(), whose signatures differ
     * between PHPUnit 5 and 9. (Do not write those annotation names in prose here: PHPUnit parses them.)
     *
     * @before
     */
    public function snapshotStaticState()
    {
        # Load any local .env.php first, so it can't override the settings made by each test.
        \Afterpay\SDK\Config::get('merchantId');

        $this->configSnapshot = \Closure::bind(static function () {
            return self::$data;
        }, null, \Afterpay\SDK\Config::class)->__invoke();

        $this->resetPersistentStorage();

        $deprecations = &$this->deprecations;

        set_error_handler(function ($errno, $errstr) use (&$deprecations) {
            if ($errno === E_USER_DEPRECATED) {
                $deprecations[] = $errstr;

                return true;
            }

            return false;
        });
    }

    /**
     * @after
     */
    public function restoreStaticState()
    {
        restore_error_handler();

        $snapshot = $this->configSnapshot;

        \Closure::bind(static function () use ($snapshot) {
            self::$data = $snapshot;
        }, null, \Afterpay\SDK\Config::class)->__invoke();

        $this->resetPersistentStorage();
    }

    private function resetPersistentStorage()
    {
        \Closure::bind(static function () {
            self::$instance = null;
            self::$mysqlDeprecationTriggered = false;
        }, null, \Afterpay\SDK\PersistentStorage::class)->__invoke();
    }

    public function testMysqlStorageTriggersDeprecationOnce()
    {
        if (! extension_loaded('mysqli')) {
            $this->markTestSkipped("The 'mysqli' extension is not loaded");
        }

        \Afterpay\SDK\Config::set('db.api', 'mysqli');
        \Afterpay\SDK\Config::set('db.host', '127.0.0.1');
        \Afterpay\SDK\Config::set('db.port', '1'); # Nothing listens here, so the connection fails fast.

        for ($i = 0; $i < 2; $i++) {
            try {
                new \Afterpay\SDK\PersistentStorage();
                $this->fail('Expected the connection to fail');
            } catch (\Afterpay\SDK\Exception $e) {
                # Expected.
            }
        }

        $this->assertEquals([ \Afterpay\SDK\PersistentStorage::MYSQL_DEPRECATION_MESSAGE ], $this->deprecations);
    }

    public function testCallbackStorageDoesNotTriggerDeprecation()
    {
        \Afterpay\SDK\Config::set('callback.active', true);
        \Afterpay\SDK\Config::set('callback.getLastUpdateDate', __CLASS__ . '::getLastUpdateDate');
        \Afterpay\SDK\Config::set('callback.getOrderMinimum', __CLASS__ . '::getOrderMinimum');
        \Afterpay\SDK\Config::set('callback.getCurrency', __CLASS__ . '::getCurrency');

        $min = \Afterpay\SDK\PersistentStorage::get('orderMinimum');

        $this->assertEquals([], $this->deprecations);
        $this->assertInstanceOf('\Afterpay\SDK\Model\Money', $min);
        $this->assertEquals('1.00 AUD', $min->toString());
    }

    public static function getLastUpdateDate()
    {
        return date('Y-m-d H:i:s'); # Fresh, so no API call is made.
    }

    public static function getOrderMinimum()
    {
        return '1.00';
    }

    public static function getCurrency()
    {
        return 'AUD';
    }
}
