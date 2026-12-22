# Cybersalt Related Articles

A free Joomla 5 / 6 site module that shows visitors where to go next.

- On a **category page** it lists the category's subcategories and its articles.
- On an **article page** it lists the other articles in the same category, or articles that share a tag with it.

Element: `mod_currentcat_children_and_articles`. Product page: [cybersalt.com/extensions/related-articles](https://www.cybersalt.com/extensions/related-articles).

---

## Options

| Tab | Options |
|---|---|
| Module | Category pages and article pages on or off, and each section on or off (subcategories, category articles, related articles). Related by category or by shared tags (falls back to the category when an article has no tags). Subcategory depth, categories to leave out, and limits |
| Order and featured | Order by publish date, created, modified, title, hits or article order; direction; show, only or hide featured. Set separately for category pages and article pages |
| Display | List, or a grid of up to 2 or 3 columns; headings, with the category name under them (optionally linked); text, heading, link, link-hover and divider colours; a Custom CSS box |
| Advanced | Alternative layout |

The module respects access levels, publishing state and the site language, like Joomla's own article lists. When there's nothing to list, it isn't shown.

---

## Installing

1. Download the latest `mod_currentcat_children_and_articles_v*.zip` from [Releases](https://github.com/cybersalt/cybersalt-related-articles/releases) or the product page.
2. In Joomla admin, go to **System → Install → Extensions** and upload the zip.
3. Go to **Content → Site Modules → New → Cybersalt Related Articles**, pick a position, and assign it to the menu items where it should show.

Updates arrive through **System → Update → Extensions** like any other extension.

---

## Building

```powershell
powershell -ExecutionPolicy Bypass -File build.ps1 -Release
```

Needs 7-Zip and [Joomla-Brain](https://github.com/cybersalt/Joomla-Brain) beside this repo (for the shipped-file integrity list).

---

## Language support

English (en-GB).

---

## License

GNU General Public License v2 or later. See [LICENSE](LICENSE).

Changes are listed in [CHANGELOG.md](CHANGELOG.md).
