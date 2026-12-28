# Third-party notices

resume-platform is licensed under GPL-3.0. It bundles or installs the components below, which remain under their own licenses.

## Templates

| Component | Author | License | Location |
|---|---|---|---|
| Kards | [StyleShout](https://www.styleshout.com/free-templates/kards/) | [CC BY 3.0](https://creativecommons.org/licenses/by/3.0/) | `src/site/templates/kards/` (see `readme.txt`) |
| Freemo | Diego Pereira, DotRex | GPL-3.0 | `src/site/templates/freemo/` (see `LICENSE`) |

Both templates were modified for this project: they now render content from the database and use configurable colors. Kards and its demo images are credited here in accordance with its license. The attribution must be preserved in any redistribution.

## Back-office libraries

Located in `src/backoffice/admin/assets/`.

| Component | License | Location |
|---|---|---|
| Sofia Sans | SIL OFL 1.1 | `fonts/` (see `OFL.txt`) |
| Font Awesome 4.2 | Font SIL OFL 1.1, CSS MIT | `vendor/fa4/` |
| CV Pagella, derived from TeX Gyre Pagella 2.501 (GUST e-foundry), converted to TrueType, reduced to Latin characters and renamed | GUST Font License | `fonts/cv/` (see `GUST-FONT-LICENSE.txt`) |

## PHP dependencies

Installed by Composer at image build time. See `src/site/composer.lock` for exact versions.

| Component | License |
|---|---|
| dompdf | LGPL-2.1 |
| php-font-lib | LGPL-2.1-or-later |
| php-svg-lib | LGPL-3.0-or-later |
| masterminds/html5 | MIT |
| sabberworm/php-css-parser | MIT |
| thecodingmachine/safe | MIT |
