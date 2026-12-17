# Changelog

All notable changes to `Netgsm` will be documented in this file

## 1.1.0

- Adds the `v3` client (`services.netgsm.client = 'v3'`) for the Netgsm SMS API v3 (HTTPS, Bearer token, cached in the Laravel cache). Requires `bahricanli/netgsm-php` ^1.1.

## 2.0.0 - 2017-02-28

_This update includes api-breaking changes._

- Netgsm client functionality is not handed by this package anymore.
- Inherits the common functionality from `erdemkeren/Netgsm-php`.
- Replaces the `JetSMSMessage` class with `ShortMessage` class.
- Adds `MessagesWereSent` and `SendingMessages` events.
- All class names and namespaces which contains `JetSMS` has been changed with `Netgsm` for better camel case support.
- Updates test for new implementations.
- Updates docs.

## 1.0.0 - 2016-11-22
- First release of the package.
