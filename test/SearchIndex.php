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

namespace Afterpay\SDK\Test;

/**
 * Helper for integration tests that read orders back through the API's search service.
 *
 * Newly captured orders take a variable amount of time to be indexed by the search service. A fixed sleep
 * makes the tests flaky whenever the Sandbox is slower than usual, so poll instead: send a fresh request until
 * the response is the one the test expects, or until the timeout passes.
 */
final class SearchIndex
{
    /**
     * @param callable $sendRequest Builds, sends and returns a new \Afterpay\SDK\HTTP\Request on every call.
     *                              (A Request instance can't be sent more than once.)
     * @param callable $isReady     Receives the \Afterpay\SDK\HTTP\Response and returns true once it is as expected.
     * @param int $timeoutSeconds
     * @param int $intervalSeconds
     * @return \Afterpay\SDK\HTTP\Request The last request sent. If the timeout passed, its response is left
     *                                    for the test's own assertions to report.
     */
    public static function waitFor(callable $sendRequest, callable $isReady, $timeoutSeconds = 30, $intervalSeconds = 2)
    {
        $deadline = time() + $timeoutSeconds;

        while (true) {
            $request = call_user_func($sendRequest);

            if (call_user_func($isReady, $request->getResponse()) || time() + $intervalSeconds > $deadline) {
                return $request;
            }

            sleep($intervalSeconds);
        }
    }
}
