# Changelog

This project follows [Semantic Versioning](https://semver.org/).

## Unreleased

First public version.

### Added

- `install.sh` one-command installation and administrator account creation
- Published Docker images and a release bundle
- Three templates: Kards, Freemo and Terminal
- User, configuration, operations and development documentation

### Changed

- Application code now ships inside the Docker images, with uploads in a dedicated volume
- Domains are configured through the environment
- nginx and PHP workers no longer run as root
- PHP errors are logged rather than displayed

### Security

- `X-Forwarded-For` is only read when `TRUST_PROXY=true`
- nginx refuses to run PHP from uploads and hides Composer files
- Unknown host names can no longer reach the back office
