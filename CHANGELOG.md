# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project
adheres to [Semantic Versioning](https://semver.org/).


## [Unreleased]

## [1.4.0] - 2027-01-01

### Changed
- **The commands of the screens are described in the API reference.** The
  panel's `runMethod` used to say only that `method` is a string. Every
  operator action of the instance page (suspend, resume, cancel, retry or skip
  a batch, retry, resolve or skip an effect, close an incident, redeliver,
  transition, patch the context) and the start of a process now carries its
  summary and the keys it reads from `payload`, so the reference at `/api/doc`
  lists them one by one. The callbacks of the diagram (`flowState`, `overview`,
  `toggleSwitch`, `subprocess`, `moveHere`) say in their summary that the
  diagram sends positional `parameters`. A test keeps it so:
  `ScreenCommandSchema::undeclared()` is empty for both screens. No behaviour
  changes. The pack requires core `^1.89`.
## [1.3.0] - 2026-12-31

### Added
- **A top-bar indicator `admin.process`.** It counts the open incidents, the
  instances that wait for an operator: a warning from
  `admin-process.health.incidents.warning` of them, an error from
  `health.incidents.failing`, the same thresholds as the health check. A click
  leads to the incident list. Only people who hold
  `admin.process.incidents.view` see it: everybody else is told `ok`, and the
  engine is not asked for them. `admin-process.indicator.enabled` => false
  removes it. Frontend plugins and the mascot hear it as `status:change`
  (core 1.85).
- **A shortcut in the menu of the mascot.** With
  `dskripchenko/laravel-admin-mascot` installed, the pack adds "Waiting for an
  operator" to its menu, for the people who hold
  `admin.process.incidents.view`. `admin-process.mascot_menu` => false keeps it
  out. The mascot is a `suggest` in `composer.json`, not a requirement: without
  it nothing happens.

## [1.2.0] - 2026-11-01

### Added
- **Health checks** for dskripchenko/laravel-admin-health, registered when it
  is installed (`suggest`): `process.incidents`, `process.unknown_effects`,
  `process.timers`, `process.queues` — thresholds in `admin-process.health`.

### Changed
- Requires dskripchenko/laravel-process-engine ^1.2 (process-engine 1.3:
  quorum joins, undoing late results, health counters).

## [1.1.1] - 2026-10-27

### Fixed
- **The summary of the instance page and the process page was empty**: infolist
  entries read a top-level key of the screen state, not a dotted path. The
  summary also goes as `summary_<key>` now (`summary` stays).
- The process and instance pages name the process and its batch stages by
  their labels.

## [1.1.0] - 2026-10-27

### Added
- **Processes**: the latest version of each process with running, with-incident
  and failed-in-a-day counts.
- **The process page** (`/screens/process-definition?name=`): the diagram with
  instances per state, switches of switchable stages on the nodes
  (`admin.process.switches`), the list of stages with who switched them off and
  why, the latest instances, and a start form for processes listed in
  `admin-process.startable` (`admin.process.start`), with stages switched off for
  that run.
- **Batches on the instance page**: batch stages with their counters, failed and
  deferred elements, the actions «Retry batch elements» and «Skip the rest of the
  batch»; the progress of a running batch on its diagram node.
- Requires `dskripchenko/laravel-process-engine` ^1.1.

## [1.0.1] - 2026-10-27
### Fixed
- **The instance page took another screen's `?id=1` for an instance id.** The
  panel describes every screen while it builds its manifest, with the query
  string of the page that is open; the id reached PostgreSQL's uuid column,
  which rejected it — and inside a host's request transaction that aborted
  every later query. Only UUIDs are taken for an instance id now.

## [1.0.0] - 2026-10-26

### Added

- The instance list with filters by process, status, business key,
  incidents and date, live refresh, and suspend / resume / cancel row actions.
- The incident list, open incidents first, with a resolve action.
- The instance page: summary, the diagram (`Layout::flow`) polled live with
  drill-down into compound states and child processes, expected events and
  timers, context, effects, incidents and stuck events, the journal.
- Operator actions on the page: suspend, resume, cancel (optionally with
  compensation), retry an effect, resolve an incident, redeliver an event,
  move to a state (also from the diagram's drawer), edit the context (an
  object or a JSON Patch), settle or skip an effect.
- Permissions `admin.process.instances.view`, `admin.process.incidents.view`,
  `admin.process.operate`, `admin.process.manage`.
- A dashboard card with the engine's health.
- Russian source strings with an English translation.

[1.0.0]: https://github.com/dskripchenko/laravel-admin-process/releases/tag/v1.0.0
