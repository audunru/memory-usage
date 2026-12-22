# [7.0.0](https://github.com/audunru/memory-usage/compare/v6.0.0...v7.0.0) (2026-12-22)

* feat!: require PHP 8.4 ([#126](https://github.com/audunru/memory-usage/issues/126)) ([3f29d54](https://github.com/audunru/memory-usage/commit/3f29d543aee2af32ad0956a243573a9f0eeb6e1f))

### BREAKING CHANGES

* PHP 8.4 is now the minimum required version.

# [6.0.0](https://github.com/audunru/memory-usage/compare/v5.1.1...v6.0.0) (2026-12-13)

* feat!: measure memory and response time after the response is sent ([#111](https://github.com/audunru/memory-usage/issues/111)) ([eaa46ed](https://github.com/audunru/memory-usage/commit/eaa46ed320d9c387b6712684ff8ce69bd3f569f9)), closes [#107](https://github.com/audunru/memory-usage/issues/107)

### BREAKING CHANGES

* The RequestHandled listeners in
  audunru\MemoryUsage\Listeners are replaced by terminable middleware in
  audunru\MemoryUsage\Http\Middleware. The config is unchanged. The
  memory-usage header is no longer set on streamed responses.

  * fix: skip memory-usage header for file downloads and correct README

  * fix: measure before deferred callbacks run

  * fix: skip header for paths in ignore_patterns of a rule

  * docs: describe middleware order and header value

  * fix: measure memory before the slow response is logged

  * docs: describe what work is included in the measurement

## [5.1.1](https://github.com/audunru/memory-usage/compare/v5.1.0...v5.1.1) (2026-06-19)


### Bug Fixes

* reset peak memory usage per matched request ([#96](https://github.com/audunru/memory-usage/issues/96)) ([2293065](https://github.com/audunru/memory-usage/commit/229306529840680c0441b6abada4c9bac68069e9))

# [5.1.0](https://github.com/audunru/memory-usage/compare/v5.0.0...v5.1.0) (2026-05-25)


### Features

* add Trivy security scan workflow ([#91](https://github.com/audunru/memory-usage/issues/91)) ([240920f](https://github.com/audunru/memory-usage/commit/240920fe6e583159b494b4663678f741d7d5024f))

# [5.0.0](https://github.com/audunru/memory-usage/compare/v4.0.5...v5.0.0) (2026-03-24)


### Features

* laravel 13 support ([#85](https://github.com/audunru/memory-usage/issues/85)) ([6e71d96](https://github.com/audunru/memory-usage/commit/6e71d968c3a1a426fb73d9e4a9965b2a157defc4))


### BREAKING CHANGES

* Laravel 13 is now the minimum required version, which also means PHP 8.3 is required

## [4.0.5](https://github.com/audunru/memory-usage/compare/v4.0.4...v4.0.5) (2025-11-15)


### Bug Fixes

* force semantic release ([cccb888](https://github.com/audunru/memory-usage/commit/cccb888758d8a0e319e8cf58dfaf982f36a83965))

# Changelog

## [4.0.3](https://github.com/audunru/memory-usage/compare/v4.0.2...v4.0.3) (2025-10-02)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#62](https://github.com/audunru/memory-usage/issues/62)) ([291d0ec](https://github.com/audunru/memory-usage/commit/291d0ec017c4c953ffae9dd0cadc58e9c07f3fff))
* **deps:** bump laravel/framework in the production-dependencies group ([#61](https://github.com/audunru/memory-usage/issues/61)) ([fee3955](https://github.com/audunru/memory-usage/commit/fee3955f0c5fc9c2ec07ef3f053beac35284e95b))

## [4.0.2](https://github.com/audunru/memory-usage/compare/v4.0.1...v4.0.2) (2025-09-16)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#54](https://github.com/audunru/memory-usage/issues/54)) ([1e1af54](https://github.com/audunru/memory-usage/commit/1e1af545602739c4b2edcd9778d5a10632671886))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#60](https://github.com/audunru/memory-usage/issues/60)) ([e2ecc92](https://github.com/audunru/memory-usage/commit/e2ecc92008d046ef536c96f0740398cd35c1b316))
* **deps-dev:** bump the development-dependencies group with 3 updates ([#50](https://github.com/audunru/memory-usage/issues/50)) ([6c481e6](https://github.com/audunru/memory-usage/commit/6c481e6651d6edf6f840f796b690b84b15011a5b))
* **deps-dev:** bump the development-dependencies group with 3 updates ([#56](https://github.com/audunru/memory-usage/issues/56)) ([6b96254](https://github.com/audunru/memory-usage/commit/6b9625472317e50ca17e56fd447b04cb14c80de5))
* **deps:** bump actions/checkout from 4 to 5 ([#57](https://github.com/audunru/memory-usage/issues/57)) ([d20c714](https://github.com/audunru/memory-usage/commit/d20c714f81861910961d73cfb721fa6bdbca55da))
* **deps:** bump amannn/action-semantic-pull-request from 5 to 6 ([#58](https://github.com/audunru/memory-usage/issues/58)) ([efa599f](https://github.com/audunru/memory-usage/commit/efa599fb47579b14d9f3220a424b7e0d993e6cc3))
* **deps:** bump laravel/framework in the production-dependencies group ([#55](https://github.com/audunru/memory-usage/issues/55)) ([ee6aaaa](https://github.com/audunru/memory-usage/commit/ee6aaaa08a4521a5d3acee840ca347470767dcf9))
* **deps:** bump laravel/framework in the production-dependencies group ([#59](https://github.com/audunru/memory-usage/issues/59)) ([2c694ca](https://github.com/audunru/memory-usage/commit/2c694caaa3e804ed262f8322ab13ea52ff56e2ea))
* **deps:** bump the production-dependencies group with 2 updates ([#53](https://github.com/audunru/memory-usage/issues/53)) ([b53fdb2](https://github.com/audunru/memory-usage/commit/b53fdb2a51908a1bba0ca274dc343483c4d1eff3))

## [4.0.1](https://github.com/audunru/memory-usage/compare/v4.0.0...v4.0.1) (2025-06-07)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#43](https://github.com/audunru/memory-usage/issues/43)) ([dbf56ec](https://github.com/audunru/memory-usage/commit/dbf56ecd863d0c6c6bf4983aa3c7b8f272bed4e8))
* **deps-dev:** bump the development-dependencies group across 1 directory with 3 updates ([#48](https://github.com/audunru/memory-usage/issues/48)) ([48ccfd2](https://github.com/audunru/memory-usage/commit/48ccfd29e05b6aaf9a5bb0311ae41c4f10288e0f))
* **deps:** bump laravel/framework in the production-dependencies group ([#49](https://github.com/audunru/memory-usage/issues/49)) ([821f204](https://github.com/audunru/memory-usage/commit/821f204955b34a7a59f64705e6ac51f0c2bab6e3))
* **deps:** bump league/commonmark in the composer group ([#47](https://github.com/audunru/memory-usage/issues/47)) ([727d03c](https://github.com/audunru/memory-usage/commit/727d03c1d3a303a55fe283e53b125632b577d731))
* **deps:** bump the production-dependencies group with 2 updates ([#42](https://github.com/audunru/memory-usage/issues/42)) ([c46b0fd](https://github.com/audunru/memory-usage/commit/c46b0fd8de65d5cebdcbcabb6da0dbf1225476d8))
* **deps:** bump the production-dependencies group with 2 updates ([#45](https://github.com/audunru/memory-usage/issues/45)) ([f0dff0e](https://github.com/audunru/memory-usage/commit/f0dff0eee347de64898de0381a744b96eb4a02b8))

## [4.0.0](https://github.com/audunru/memory-usage/compare/v3.0.0...v4.0.0) (2025-03-22)


### ⚠ BREAKING CHANGES

* laravel octane support ([#40](https://github.com/audunru/memory-usage/issues/40))

### Features

* laravel octane support ([#40](https://github.com/audunru/memory-usage/issues/40)) ([a768d53](https://github.com/audunru/memory-usage/commit/a768d53803c1d4ebd1d57e33116351c4d81c71c4))

## [3.0.0](https://github.com/audunru/memory-usage/compare/v2.0.8...v3.0.0) (2025-03-16)


### ⚠ BREAKING CHANGES

* laravel 12 support ([#38](https://github.com/audunru/memory-usage/issues/38))

### Features

* laravel 12 support ([#38](https://github.com/audunru/memory-usage/issues/38)) ([299d3c5](https://github.com/audunru/memory-usage/commit/299d3c54f4989fe3b9e13555fa60441785160964))


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#34](https://github.com/audunru/memory-usage/issues/34)) ([574c065](https://github.com/audunru/memory-usage/commit/574c06533a98347c2c108fab34004e4a1f1b0dd7))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#36](https://github.com/audunru/memory-usage/issues/36)) ([8627d66](https://github.com/audunru/memory-usage/commit/8627d66808bd126628a3ed27734dde4af82b1b88))
* rename master branch to main ([28c2f90](https://github.com/audunru/memory-usage/commit/28c2f903891cc09550ed37daecbf0453c493ff6b))

## [2.0.8](https://github.com/audunru/memory-usage/compare/v2.0.7...v2.0.8) (2025-03-07)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#32](https://github.com/audunru/memory-usage/issues/32)) ([5c7ef94](https://github.com/audunru/memory-usage/commit/5c7ef94e51bfe221ecd943f0020307a26213b995))
* **deps-dev:** bump friendsofphp/php-cs-fixer from 3.68.5 to 3.69.0 ([#28](https://github.com/audunru/memory-usage/issues/28)) ([3b39cde](https://github.com/audunru/memory-usage/commit/3b39cde39433523d6c63f70f68964c23daf50e9b))
* **deps-dev:** bump orchestra/testbench from 9.9.0 to 9.10.0 ([#27](https://github.com/audunru/memory-usage/issues/27)) ([1bed8a9](https://github.com/audunru/memory-usage/commit/1bed8a9719bb41f913d04b19864c9863446d0cb4))
* **deps-dev:** bump the development-dependencies group with 3 updates ([#31](https://github.com/audunru/memory-usage/issues/31)) ([5e5f13e](https://github.com/audunru/memory-usage/commit/5e5f13e795bb98e84490215dd2a87ea04bda52bd))
* **deps:** bump laravel/framework in the composer group ([#33](https://github.com/audunru/memory-usage/issues/33)) ([a793b22](https://github.com/audunru/memory-usage/commit/a793b227e41fc9b3698df632d7776b417faf38fa))
* **deps:** bump laravel/framework in the production-dependencies group ([#30](https://github.com/audunru/memory-usage/issues/30)) ([cd9f040](https://github.com/audunru/memory-usage/commit/cd9f040d2c0f5b41fe46fac6f61aaef4f90699a9))

## [2.0.7](https://github.com/audunru/memory-usage/compare/v2.0.6...v2.0.7) (2025-02-14)


### Miscellaneous Chores

* **deps:** bump spatie/laravel-package-tools from 1.18.3 to 1.19.0 ([#25](https://github.com/audunru/memory-usage/issues/25)) ([4961835](https://github.com/audunru/memory-usage/commit/49618354d37b6290456fb732b7ab22807ad309f9))

## [2.0.6](https://github.com/audunru/memory-usage/compare/v2.0.5...v2.0.6) (2025-02-01)


### Miscellaneous Chores

* dependabot config ([4c3551a](https://github.com/audunru/memory-usage/commit/4c3551a9e6f3477ef023844469942a73d4b45bab))
* **deps-dev:** bump orchestra/testbench from 9.2.0 to 9.9.0 ([#22](https://github.com/audunru/memory-usage/issues/22)) ([f4f2cbb](https://github.com/audunru/memory-usage/commit/f4f2cbb00f6e70242d695c9b7c8a688c32fbb013))
* **deps:** bump laravel/framework from 11.31.0 to 11.41.3 ([#21](https://github.com/audunru/memory-usage/issues/21)) ([7572210](https://github.com/audunru/memory-usage/commit/757221066ccb3864920b9b4df7cce7dadab7b238))

## [2.0.5](https://github.com/audunru/memory-usage/compare/v2.0.4...v2.0.5) (2024-12-10)


### Miscellaneous Chores

* **deps:** bump laravel/framework ([#17](https://github.com/audunru/memory-usage/issues/17)) ([07e9d3d](https://github.com/audunru/memory-usage/commit/07e9d3d6c3f138d0a93610c52105dfd670329b7d))
* **deps:** bump league/commonmark ([#19](https://github.com/audunru/memory-usage/issues/19)) ([fc0b1b4](https://github.com/audunru/memory-usage/commit/fc0b1b4317c35db8dbefa9f872131d2ed25e72c0))

## [2.0.4](https://github.com/audunru/memory-usage/compare/v2.0.3...v2.0.4) (2024-11-06)


### Miscellaneous Chores

* **deps:** bump symfony/process ([#15](https://github.com/audunru/memory-usage/issues/15)) ([84ec05d](https://github.com/audunru/memory-usage/commit/84ec05dd5d0e063db941e3b2e46ec3ee8f38880a))

## [2.0.3](https://github.com/audunru/memory-usage/compare/v2.0.2...v2.0.3) (2024-11-06)


### Miscellaneous Chores

* **deps:** bump symfony/http-foundation ([#13](https://github.com/audunru/memory-usage/issues/13)) ([80b726f](https://github.com/audunru/memory-usage/commit/80b726f41c235fb86b4ddcbf69724fe95b2701b8))

## [2.0.2](https://github.com/audunru/memory-usage/compare/v2.0.1...v2.0.2) (2024-08-25)


### Miscellaneous Chores

* update dependencies ([7d2c9f9](https://github.com/audunru/memory-usage/commit/7d2c9f9022f0b9d254162473ea5e85bb93e95019))

## [2.0.1](https://github.com/audunru/memory-usage/compare/v2.0.0...v2.0.1) (2024-05-20)


### Miscellaneous Chores

* parallel php-cs-fixer ([2cabbc2](https://github.com/audunru/memory-usage/commit/2cabbc2fe18e0574ee2532dd9d6726a55f7a10ff))
* update dependencies ([5384e59](https://github.com/audunru/memory-usage/commit/5384e59da544e7876b1674e6ec62750991164151))

## [2.0.0](https://github.com/audunru/memory-usage/compare/v1.0.1...v2.0.0) (2024-04-07)


### Features

* laravel 11 support ([#8](https://github.com/audunru/memory-usage/issues/8)) ([0b81a0b](https://github.com/audunru/memory-usage/commit/0b81a0bd4523e04c7bb341b9aa357cd6dcb9b442))


### Miscellaneous Chores

* release 2.0.0 ([35ee138](https://github.com/audunru/memory-usage/commit/35ee138abb674e8473fe77ceae296ba292f14f8f))

## [1.0.1](https://github.com/audunru/memory-usage/compare/v1.0.0...v1.0.1) (2024-04-07)


### Miscellaneous Chores

* delete prettier config ([e50c7cc](https://github.com/audunru/memory-usage/commit/e50c7ccffac71b9858e402e8811a1e8a63e73f47))
* update dependencies ([2377848](https://github.com/audunru/memory-usage/commit/23778488f22dced9b5bf9f7cd4976d2a620005ee))
* update phpunit ([81c64bf](https://github.com/audunru/memory-usage/commit/81c64bf5facaa6de5137286c4ae65ffa6b0386c6))
* update styleci config ([0a30921](https://github.com/audunru/memory-usage/commit/0a30921b3d1d00786bf9720865d98c2e03a1fc9f))
