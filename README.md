# resume-platform

A self-hosted resume and portfolio site with a full back office. Everything on the public site is edited from the admin area, with no code to touch: experience, education, skills, projects, colors, SEO and the design itself.

Built with PHP 8.2, MariaDB and nginx. Runs with Docker.

## Features

**Public site**

- Three interchangeable designs: Kards, Freemo and Terminal
- Timeline merging experience, education and life events
- PDF export of the resume
- Targeted resume variants through a URL, such as `?profile=devops`
- Portfolio with Markdown articles
- Contact form

**Back office**

- Content management for every section of the resume
- Color customizer with live preview, SEO settings and template switcher
- Visit analytics, IP blocking and automatic blocking after repeated failed logins
- Contact message inbox
- Job application tracker with a browser bookmarklet

## Quick start

You need Docker with the Compose plugin, and `openssl`.

```bash
git clone https://github.com/FloChams/resume-platform.git
cd resume-platform
./install.sh
```

The script generates random database passwords, starts the stack and creates your administrator account. With the default settings, open:

- Public site: <http://cv.localhost:8085>
- Back office: <http://bo.localhost:8085>

The public site is empty until you fill it in. Start with **Profile** in the back office.

## Documentation

| Guide | Content |
|---|---|
| [Installation and operations](docs/installation.md) | Production deployment, HTTPS, backups, upgrades |
| [Configuration](docs/configuration.md) | Every environment variable |
| [User guide](docs/user-guide.md) | How to use the back office |
| [Development](docs/development.md) | Project layout, conventions, adding a template, releases |

## Security and privacy

Read [SECURITY.md](SECURITY.md) before exposing an instance to the internet. In particular, visit analytics store visitor IP addresses and send them to the third-party service ip-api.com, which may require a notice to your visitors depending on where you operate.

## License

[GPL-3.0](LICENSE). Bundled templates and libraries keep their own licenses, listed in [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md). The Kards template requires attribution.
