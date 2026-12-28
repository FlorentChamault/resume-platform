# User guide

Sign in to the back office with the account created during installation. The interface is in French, so this guide gives each screen's French name in parentheses.

The menu is on the left, the list of items in the middle and the selected item on the right. On a phone, these appear one after the other. Press Ctrl K (Cmd K on a Mac), or use **Chercher** at the bottom of the menu, to find any item by name.

## First steps

1. **Profile** (Profil): enter your name, titles, introduction, photo and contact details.
2. **Experience** (Expériences), **Education** (Formations), **Skills** (Compétences): add your career. Skills belong to a category, so create the category first.
3. **Template** (Modèle): pick a design for the public site.
4. **Colors** (Couleurs) and **SEO** (Référencement): adjust the look and the search metadata.
5. **Preview** (Aperçu du site): check the result.

## Content

| Screen | What it manages |
|---|---|
| Profile (Profil) | Name, titles, introduction, photo, contact details |
| Experience (Expériences) | Jobs and achievements. Pin one to show it first when several are current |
| Education (Formations) | Degrees and courses |
| Skills (Compétences) | Categories, skills, levels from 0 to 100, optional subcategories |
| Projects (Projets) | Portfolio entries, written in Markdown, each with its own article page |
| Passions | The "Passions" section: an icon, a title and a description |
| Life events (Voyages et loisirs) | Travel, hobbies and certifications, merged into the timeline |

Content you write can include HTML, and it is displayed without being escaped. Only give back-office access to people you trust.

## Targeted resumes

**Resume versions** (Versions du CV) create variants of your resume that show only selected items. Each version has a slug, used in the URL:

```
https://cv.example.com/?profile=devops
```

The PDF export follows the same parameter: `/export.php?profile=devops`. Without it, `/export.php` exports the full resume.

## Appearance

- **Template** (Modèle) switches between Kards, Freemo and Terminal without losing content.
- **Colors** (Couleurs) changes the palette with a live preview.
- **SEO** (Référencement) sets page titles, descriptions and social sharing data.

## Contact form

Messages sent through the public site appear in **Messages** and are sent to the email address in **Profile**. Leave that address empty to disable the form. Email delivery requires working outbound mail on the server, which the default Docker setup does not configure.

## Monitoring and blocking

**Visits** (Visites) shows visits and clicks, and **Logins** (Connexions) shows login attempts. You can block an IP address from there, and repeated failed logins lead to an automatic block. Blocked visitors are sent to a page offering a small game.

Accurate IP addresses require a correct `TRUST_PROXY` setting. See [configuration](configuration.md).

## Job board

**Applications** (Candidatures) tracks your job applications, with their source chosen from a list. When you paste the text of a job posting, the screen gives a match score, lists the posting's requirements and shows which ones your base resume and your skills cover. **Actualiser le match** recomputes the score after you change your skills.

**Préparer le CV ciblé** builds a PDF resume for that application from your base resume:

- the experiences are those of the base resume, word for word, reordered so the most relevant come first;
- the skills the posting asks for and that are listed under **Compétences** are added, and the posting's keywords are set in bold;
- the title follows the posting's job title. "Engineer" and "ingénieur" always become "Specialist" and "Spécialiste", since engineer is a regulated title in some countries, Quebec among them;
- bullets are trimmed until the resume fits on two pages.

Edit the result under **Modifier le CV**. It only belongs to that application: the base resume does not change. Matching understands postings in English and French.

### Base resume

**CV de base** holds the text every targeted resume starts from. The first time, it is built from the site's content: read it and save it. It has one tab per language. **+ Ajouter une langue** copies the open tab into a new language for you to translate by hand, then **Enregistrer** adds it. A targeted resume uses the version in the posting's language when you have one. Only languages written in the Latin alphabet are offered, as the PDF font has no other scripts.

The bookmarklet, under **Capturer une annonce**, fills in the form with the job posting you are viewing in your browser.

## Account

**Account** (Mon compte), at the bottom of the menu, lets you change your own credentials.
