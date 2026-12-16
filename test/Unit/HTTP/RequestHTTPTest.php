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

namespace Afterpay\SDK\Test\Unit\HTTP;

require_once __DIR__ . '/../../autoload.php';

use PHPUnit\Framework\TestCase;

class RequestHTTPTest extends TestCase
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @return \Afterpay\SDK\HTTP\Request\Ping
     */
    private function createRequest()
    {
        return new \Afterpay\SDK\HTTP\Request\Ping(
            new \Afterpay\SDK\MerchantAccount('100100000', 'secret', 'sandbox')
        );
    }

    public function testStringRequestBody()
    {
        $request = $this->createRequest();
        $request->setRequestBody('{"a":1}');

        $this->assertEquals('{"a":1}', $request->getRawBody());
        $this->assertContains('Content-Length: 7', $request->getHeaders());
    }

    public function testArrayRequestBodyIsJsonEncoded()
    {
        $request = $this->createRequest();
        $request->setRequestBody([ 'a' => 1 ]);

        $this->assertEquals('{"a":1}', $request->getRawBody());
    }

    public function testIntegerRequestBodyException()
    {
        $request = $this->createRequest();

        try {
            $request->setRequestBody(123);
            $this->fail('Expected InvalidArgumentException');
        } catch (\Afterpay\SDK\Exception\InvalidArgumentException $e) {
            $this->assertEquals('Expected string, array or object; integer given', $e->getMessage());
        }
    }

    public function testNullRequestBodyException()
    {
        $request = $this->createRequest();

        try {
            $request->setRequestBody(null);
            $this->fail('Expected InvalidArgumentException');
        } catch (\Afterpay\SDK\Exception\InvalidArgumentException $e) {
            $this->assertEquals('Expected string, array or object; NULL given', $e->getMessage());
        }
    }

    public function testUnencodableRequestBodyException()
    {
        $request = $this->createRequest();

        try {
            $request->setRequestBody([ 'a' => "\xB1\x31" ]); # Invalid UTF-8
            $this->fail('Expected InvalidArgumentException');
        } catch (\Afterpay\SDK\Exception\InvalidArgumentException $e) {
            $this->assertEquals('Unable to JSON encode request body: Malformed UTF-8 characters, possibly incorrectly encoded', $e->getMessage());
        }
    }
}
