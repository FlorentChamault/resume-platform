# User guide

Sign in to the back office with the account created during installation. The interface is in French.

## First steps

1. **Profile**: enter your name, titles, introduction, photo and contact details.
2. **Experience**, **Education**, **Skills**: add your career.
3. **Templates**: pick a design for the public site.
4. **Colors** and **SEO**: adjust the look and the search metadata.
5. **Previews**: check the result.

## Content

| Screen | What it manages |
|---|---|
| Profile | Name, titles, introduction, photo, contact details |
| Experience | Jobs and achievements. Pin one to show it first when several are current |
| Education | Degrees and courses |
| Skills | Categories, skills, levels from 0 to 100, optional subcategories |
| Projects | Portfolio entries, written in Markdown, each with its own article page |
| Competencies | The "Passions" section: an icon, a title and a description |
| Life events | Travel, hobbies and certifications, merged into the timeline |

Content you write can include HTML, and it is displayed without being escaped. Only give back-office access to people you trust.

## Targeted resumes

**CV profiles** create variants of your resume that show only selected items. Each profile has a slug, used in the URL:

```
https://cv.example.com/?profile=devops
```

The PDF export follows the same parameter: `/export.php?profile=devops`. Without it, `/export.php` exports the full resume.

## Appearance

- **Templates** switches between Kards, Freemo and Terminal without losing content.
- **Colors** changes the palette with a live preview.
- **SEO** sets page titles, descriptions and social sharing data.

## Contact form

Messages sent through the public site appear in **Messages** and are sent to the email address in **Profile**. Leave that address empty to disable the form. Email delivery requires working outbound mail on the server, which the default Docker setup does not configure.

## Monitoring and blocking

**Monitoring** shows visits, clicks and login attempts. You can block an IP address from there, and repeated failed logins lead to an automatic block. Blocked visitors are sent to a page offering a small game.

Accurate IP addresses require a correct `TRUST_PROXY` setting. See [configuration](configuration.md).

## Job board

**Job board** tracks your applications. Its bookmarklet, explained on that screen, adds the job posting you are viewing in your browser in one click.

## Account

The user menu at the top right gives access to **Account**, to change your own credentials.
