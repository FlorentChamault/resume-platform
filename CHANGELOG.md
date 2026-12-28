# Changelog

This project follows [Semantic Versioning](https://semver.org/).

## Unreleased

First public version.

### Added

- `install.sh` one-command installation and administrator account creation
- Published Docker images and a release bundle
- Three templates: Kards, Freemo and Terminal
- User, configuration, operations and development documentation
- Targeted PDF resumes for each application, built from a base resume with match score, added skills and bolded keywords
- Base resume in several languages, one tab each, used in the posting's language

### Changed

- Application code now ships inside the Docker images, with uploads in a dedicated volume
- Domains are configured through the environment
- nginx and PHP workers no longer run as root
- PHP errors are logged rather than displayed
- Rebuilt back office: three-pane interface, search across all content, phone support, no more jQuery or Bootstrap

### Fixed

- The profile can be filled in on a new installation
- Saved colors now apply to the Kards template
- A refused form keeps what was typed instead of coming back empty

### Security

- Uploaded project images are checked, and their extension comes from the file's real content
- Forms sent from another site are refused
- Internal back-office files can no longer be requested directly, which allowed file uploads without signing in
- `X-Forwarded-For` is only read when `TRUST_PROXY=true`
- nginx refuses to run PHP from uploads and hides Composer files
- Unknown host names can no longer reach the back office
