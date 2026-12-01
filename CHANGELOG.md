# Changelog

## 3.2.23 - 2026-11-24

- Corrected Moodle Code Checker violations in certificate data-info classes, including import formatting and narrowly scoped exception-handler suppressions for unavailable course module records.
- Updated release metadata.

**Comparison:** [3.2.22...3.2.23](https://github.com/EduardoKrausME/moodle-mod_certificatebeautiful/compare/3.2.22...3.2.23)

## 3.2.22 - 2026-11-21

- Added certificate data validation and regression tests.
- Updated certificate automation and certificate viewing flows.

**Comparison:** [3.2.21...3.2.22](https://github.com/EduardoKrausME/moodle-mod_certificatebeautiful/compare/3.2.21...3.2.22)

This changelog documents only the two latest published GitHub releases. Each entry is based on the differences between its release tag and the immediately preceding published release. Later changes on `master` are excluded.

## 3.2.21 - 2026-10-27

- Allowed certificate issuance when an activity is accessed if explicitly configured to issue on access.
- Fixed certificate issuance for enrolled learners independently of automatic issuance triggers, with regression tests.
- Reordered language strings and corrected documentation of the Moodle event observer namespace.

**Full comparison:** [3.2.20...3.2.21](https://github.com/EduardoKrausME/moodle-mod_certificatebeautiful/compare/3.2.20...3.2.21)

## 3.2.20 - 2026-10-19

### Added

- Added an optional Moodle MCP integration notice for site administrators when `local_mcp` is not installed. The notice is shown on the Certificate Beautiful activity editing form, rather than the certificate model list.
- Added a persistent, per-user dismissal option. Dismissal is submitted through a POST form, requires a valid Moodle session key, and is limited to site administrators.
- Added a dedicated accessible Mustache template, responsive and dark-mode-aware styling, and English and Brazilian Portuguese translations for the notice.

### Changed

- Updated the optional Moodle MCP integration documentation to link to its documentation website.
- Adjusted notice placement to render it before the activity form, avoiding nested HTML forms.
- Refined the new banner's PHPDoc annotations for Moodle coding-style checks.
- Updated the plugin release to `3.2.20` and its build number to `2026101900`.

[Compare 3.2.19...3.2.20](https://github.com/EduardoKrausME/moodle-mod_certificatebeautiful/compare/3.2.19...3.2.20)

## 3.2.19 - 2026-10-15

### Changed

- Removed `db/events.php`, which previously registered the `\core\event\course_completed` observer callback `\mod_certificatebeautiful\observer::course_completed`.
- Updated the GitHub Actions CI database service from MariaDB 11 to MariaDB 11.4, including its initialization variables and health-check command.
- Updated the plugin release to `3.2.19` and its build number to `2026101500`.

[Compare 3.2.18...3.2.19](https://github.com/EduardoKrausME/moodle-mod_certificatebeautiful/compare/3.2.18...3.2.19)
