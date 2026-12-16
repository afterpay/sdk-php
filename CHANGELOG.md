# Changelog

## Version 1.8.1

_Wed 16 Dec 2026_

- Added support for PHP 8.3, 8.4 and 8.5, and prepared for PHP 9:
    - Stopped calling `curl_close()` on PHP 8.0+, where it has no effect. PHP 8.5 deprecates it, so every API request raised a deprecation notice.
    - Fixed reads of undefined variables (an error in PHP 9) when a model setter is called with no arguments or several arguments, when `Request::setRequestBody()` receives an unsupported type, and when `.env.php` doesn't define `$afterpay_sdk_env_config`.
- `PersistentStorage` now throws `Afterpay\SDK\Exception` when the MySQL connection fails on PHP 8.1+, instead of letting `mysqli_sql_exception` escape.
- Fixed API environment validation, which accepted any value beginning with "sandbox" or ending with "production".
- `Request::setRequestBody()` now throws `InvalidArgumentException` when an array or object body can't be JSON encoded.
- CI now tests PHP 8.3 - 8.5 and fails on deprecations, notices and warnings.
- Integration tests now poll the Sandbox search index instead of sleeping a fixed 3 seconds, fixing intermittent 404s in the cross-border trade (CBT) tests.
- Deprecated MySQL persistent storage (the `db.*` configuration) and `PersistentStorage::testConnection()`. They will be removed in 2.0; use callback persistence (the `callback.*` configuration) instead. When MySQL storage is used, the SDK raises a silenced `E_USER_DEPRECATED` notice once per process. It doesn't appear in default PHP error logs, but custom error handlers receive it.

## Version 1.8.0

_Fri 19 Jan 2024_

- Updated Create Checkout response to include custom checkout properties from DM if available (EIT-3646).

## Version 1.7.0

_Tue 02 Jan 2024_

- Updated Create Checkout response with Device ID if available (EIT-3456).

## Version 1.6.2

_Wed 19 Jul 2023_

- Updated the Get Configuration call to include MPID (EIT-3011).

## Version 1.6.1

_Thu 16 Mar 2023_

- Added CBT getConfiguration Parameter (EIT-2354).
- Added support for PHP 8.2 (EIT-2355).

## Version 1.6.0

_Wed 30 Nov 2022_

- Added new Persistence option using callbacks from host (EIT-2275)

## Version 1.5.0

_Fri 26 Aug 2022_

- Added support for preselected shipping options in Express Checkout with integrated shipping
- Added Europe V2 integration tests
- Fixed broken integration tests for UK where no preferred card is being returned
- Fixed broken integration tests for AU and NZ regions when simulating a decline

## Version 1.4.1

_Fri 06 May 2022_

- Add an empty class for PS upgrade compatibility (INC-1751)

## Version 1.4.0

_Thu 24 Feb 2022_

- Upgrade to the Afterpay Global API (EIT-782)

## Version 1.3.10

_Mon 24 Jan 2022_

- Installed phpunit as a dev dependency
- Standardised non-JSON responses into JSON error objects (EIT-741)

## Version 1.3.9

_Wed 05 Jan 2022_

- Added support for PHP 8.1

## Version 1.3.8

_Tue 28 Sep 2021_

- Updated the SIGNED_32BIT_INT_MIN in Model (EIT-488)

## Version 1.3.7

_Fri 10 Sep 2021_

- Add a `merchantPortalOrderUrl` property to the Payment model ([#42](https://github.com/afterpay/sdk-php/issues/42))

## Version 1.3.6

_Thu 02 Sep 2021_

- Add a setter on the HTTP class for log obfuscation

## Version 1.3.5

_Thu 12 Aug 2021_

- Restored composer.json for dist package (EIT-312)

## Version 1.3.4

_Thu 12 Aug 2021_

- Stopped bundling tests and sample code with dist package (EIT-312)

## Version 1.3.3

_Wed 28 Jul 2021_

- Added a store URL to the end of the UA header ([#25](https://github.com/afterpay/sdk-php/issues/25))

## Version 1.3.2

_Thu 22 Jul 2021_

- Added merchant portal URLs for EU

## Version 1.3.1

_Tue 20 Jul 2021_

- Expanded Get Configuration responses to include information about:
  - Cross-Border Trade (CBT) configuration
  - Active countries (EU only)

## Version 1.3.0

_Mon 19 Jul 2021_

- Added a new feature to generate a Merchant Portal URL on Order creation
- Added support for European countries: Spain (ES), France (FR) and Italy (IT)
- Updated test workflows to separate build tests from integration tests

## Version 1.2.0

_Wed 26 May 2021_

- Added support for Express Checkout ([#10](https://github.com/afterpay/sdk-php/issues/10))

## Version 1.1.2

_Tue 25 May 2021_

- Improved endpoint coverage ([#14](https://github.com/afterpay/sdk-php/issues/14))

## Version 1.1.1

_Fri 21 May 2021_

- Improved the Consumer Simulator to also simulate 2FA ([#18](https://github.com/afterpay/sdk-php/issues/18))
- Fixed a warning that could occur when validating GET requests ([#13](https://github.com/afterpay/sdk-php/issues/13))

## Version 1.1.0

_Fri 19 Feb 2021_

- Added support for the Deferred Payment Flow
- Added a new Consumer Simulator feature for integration testing

## Version 1.0.3

_Thu 04 Feb 2021_

- Added a new feature to allow platforms to add extra details to UA header

## Version 1.0.2

_Thu 03 Dec 2020_

- Added build tests to verify compatibility with PHP 8.0

## Version 1.0.1

_Wed 28 Oct 2020_

- Performed composer updates and code linting

## Version 1.0.0

_Wed 28 Oct 2020_

- Initial release
