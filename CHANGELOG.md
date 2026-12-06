## [v1.0.16] - 2026-12-06

### Changed
- Settings page: the section parameter is now read as a plain identifier (PARAM_ALPHANUMEXT)
  instead of raw text. No change to how the plugin works.

## [v1.0.15] - 2026-12-06

### Fixed
- Moodle 5.x: the Maximum members field now sits above Save changes on the group form instead of below the buttons.
- When a full group rejects a new member, the person making the change now sees a clear warning instead of the member silently not appearing.
- Maximum members is a number field (0 = unlimited).

### Changed
- Moodle Plugin CI now runs on GitHub (Moodle 4.5, 5.2 and 5.3), and Moodle's code checker passes with no errors or warnings: missing code comments added and language strings sorted (no text changed). Nothing to do after upgrading.

## [v1.0.14] - 2026-08-29

### Changed
- RELEASE RECOVERY: Republished the reviewed authoritative source under a new immutable tag because the historical tag contained a different source tree. No functional changes.

# Changelog - local_groupcap

