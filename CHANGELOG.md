# Changelog

All notable changes to Cybersalt Related Articles are documented here.

## [Unreleased]

## [1.7.0] - 2026-12-22

### 🔒 Security
- **Security hardening** of what visitors are shown on pages they can't open.

### 🚀 New
- **Settings can be translated**: every label and hint is now a language string, so the module's settings can be translated or overridden like any other extension's.
- **Alternative layouts**: the Advanced tab has Joomla's Layout field, so you can pick a layout you made in your template.
- **"Related articles" heading** for articles that share a tag. They can come from any category, so the category name is no longer shown with them.

### 🔧 Improved
- **Nothing to list, nothing shown**: the module and its title now stay off pages where it has nothing to list, such as the home page. Before, it left an empty box.
- **Columns fit the space**: the 2 and 3-column grids use fewer columns in a narrow position and on phones.
- **Limits**: new modules list up to 10 articles instead of all of them. Modules you already have keep their setting; 0 still means no limit.
- **Faster links**: the module no longer looks up each article's address one at a time.
- **Settings**: tidier tabs, on/off switches, and options that don't apply are hidden.
- **Custom CSS**: the hint now says how to keep your rules to this module, and media queries with `<` or `>` work.
- Styles are added through Joomla's asset manager, so they work on sites with a Content Security Policy.

### 🐛 Fixed
- **Archived articles** now get their related list.
- **"Use the built-in styling: No"** now leaves out all the built-in styles, also when you add Custom CSS.
- `LICENSE` now holds the GPL version 2 text, matching the module's licence (GPL 2.0 or later).

## [1.6.1] - 2026-11-12

### 🔒 Security
- **Security hardening** of the styling options.

### 🐛 Fixed
- **Two copies on one page**: placing the module twice on the same page no longer stops the page with a "Cannot redeclare function" error.
- **Exclude categories**: the categories picked in "Exclude categories" are now actually left out (the multi-select value was being read as text). A comma-separated list from older settings still works. In "Shared tags" mode, articles from excluded categories are now left out of the related list too.
- **Ordering**: the "Order by" and "Direction" options now take effect. The module was using the menu item's ordering instead.
- **Featured filter**: "Only Featured" and "Hide Featured" now work. Before, every article was shown whatever the setting.
- **Category name after heading**: the "Display category name after heading" option now works, on category pages and article pages. It was saved under one name and read under another.
- **Category name link**: on an article page, the link now goes to the article's category instead of a category with the article's ID.

### 🚀 New
- **Link the category name**: a new option (under "Display category name after heading") makes the category name a link to the category.
- **Updates**: the module now gets updates through **System → Update → Extensions**, with release notes behind the Changelog button.
- **File check**: the module's settings show whether every installed file matches the release, so an install or update that didn't finish shows up straight away.

## [1.6.0]

- Current release before this changelog was started.
