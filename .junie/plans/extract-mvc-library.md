---
sessionId: session-261205-051152-8zl8
---

# Requirements

### Overview & Goals
`lib/inanepain/mvc` is an empty directory. Create the `inanepain/mvc` library (namespace `Inane\Mvc`) by extracting the reusable MVC pieces from `src/Application`, and have the app use it.

### Scope
**In scope**
- Library skeleton modelled on `lib/inanepain/routing`: `composer.json`, `src/`, `tests/`, `phpunit.xml`, `README.adoc`, `CHANGELOG.adoc`, `justfile`.
- Move `AbstractController`, `RequestAwareAttribute` and `Event/{Routing,RequestProcessing,Rendering,Response}Event` into `Inane\Mvc`.
- Wire the library into the root `composer.json` autoload and `phpunit.xml`.
- Update `Knot\Application\Web` and `Knot\Web\MainController` to the new namespaces.

- Add `Inane\Mvc\Application\AbstractApplication`, `AbstractWeb` and `AbstractConsole` holding the core code of `Knot\Application\Web` and `Console`. `Knot` classes extend them for app-specific behaviour.

**Out of scope**
- Moving `SiteView` or app-specific wiring (users, session, site routes) into the library.
- Git submodule remote creation (the `.gitmodules` entry is added only if a remote URL is supplied).

### Improvements
- Library layout matches the other Inane libraries (`composer.json`, `src`, `tests`, `doc`, `justfile`, `phpunit.xml`, `psalm.xml`, `LICENSE`, `UNLICENSE`, `TODO.taskpaper`, `icon.png`).
- Improve `AbstractController`: readonly-friendly property hooks, typed accessors, a `ViewManager` accessor and render helpers for `Inane\View`, and `initialise()` called from the constructor.
- Improve events: one shared `MvcEvent` base extending `Inane\Event\StoppableEvent`, immutable readonly payloads, and an `Inane\Mvc\Event\Phase` enum for lifecycle names. These are dispatched through `Inane\Event\EventDispatcher`.
- Review `lib/inanepain/view` and record findings in the library `TODO.taskpaper`. The view API is used as is and not changed.

### Base Applications
- `AbstractApplication`: config, `ServiceManager`, `bootstrap()`, `bootstrapObject()`, `configureSession()`/`configureRouter()` hooks, abstract `run()`.
- `AbstractWeb`: event dispatcher setup (`addEventListener`, `addEventListenerObject`), `routing()`, `rendering()`, `responding()`, default Routing/Rendering/Response handlers, view manager setup. Protected hooks for extension.
- `AbstractConsole`: console router (`configureRouterConsole()`), `run(): bool|int`.
- Singletons stay in the `Knot` subclasses (`instance()`/`app()`); base constructors are protected.
- `Knot\Application\Web` and `Console` shrink to subclasses overriding hooks.

### Functional Requirements
- App behaviour is unchanged. The web app and CLI still run.
- The stale duplicate `src/Mvc/AbstractController.php` is removed.

# Technical Design

### Current Implementation
- `src/Application/AbstractController.php` is the live base class. It is annotated with `#[ConfigAwareAttribute(false)]` and exposes route match, request, response and service manager.
- `src/Mvc/AbstractController.php` is an older copy. It implements `ConfigAwareInterface` and references `Knot\Application\Console`.
- `src/Application/Event/*` and `RequestAwareAttribute` are used by `Web.php` and `src/Web/MainController.php`.
- Root `composer.json` maps each `Inane\X\` namespace to `lib/inanepain/x/src/`.

### Key Decisions
- Namespace `Inane\Mvc\`, with the same sub-layout as `routing`.
- The library depends only on `inanepain/http`, `routing`, `config` and `servicemanager`. It has no dependency on `Knot\*`.
- A move, not a copy. The old classes are deleted, with no aliases.

### File Structure
- `lib/inanepain/mvc/composer.json` (new, requires http, routing, config, servicemanager)
- `lib/inanepain/mvc/src/AbstractController.php`
- `lib/inanepain/mvc/src/RequestAwareAttribute.php`
- `lib/inanepain/mvc/src/Event/*.php`
- `lib/inanepain/mvc/tests/`, `phpunit.xml`, `README.adoc`, `CHANGELOG.adoc`
- Modified: root `composer.json`, root `phpunit.xml`, `src/Application/Web.php`, `src/Web/MainController.php`
- Deleted: `src/Mvc/AbstractController.php`, `src/Application/AbstractController.php`, `src/Application/RequestAwareAttribute.php`, `src/Application/Event/`

### Risks
- Any controller or `use` statement still referencing `Knot\Application\*`. Mitigate by grepping `src`, `module`, `public`, `tests` and `bin`.
- The `composer.json` of `routing` requires php `>=8.6`. Use `>=8.5` in the new library.
- Root autoload needs `composer dump-autoload`.

# Testing

### Validation Approach
- Run `composer dump-autoload`, then `./vendor/bin/phpunit -c phpunit.xml`.
- Run `php bin/inane-fw`.
- Start the web server and request `/`.

### Test Changes
- Add library tests for the event classes and controller accessors.

# Delivery Steps

### ✓ Step 1: Scaffold the inanepain/mvc library
The library skeleton exists and is autoloaded.

- Create `composer.json`, `src/`, `tests/`, `phpunit.xml`, README, CHANGELOG and `justfile` under `lib/inanepain/mvc`, modelled on `routing`.
- Add the `Inane\\Mvc\\` PSR-4 mapping to the root `composer.json`.
- Add `lib/inanepain/mvc/tests` to the root `phpunit.xml`.
- Run `composer dump-autoload`.

### ✓ Step 2: Move and improve controller, attribute and events in Inane\Mvc
The improved MVC classes live in the library and the old copies are gone.

- Add `MvcEvent` base on `StoppableEvent` and the `Phase` enum. Rebase the four events on them.
- Add `ViewManager` accessor and render helpers to `AbstractController`. Review `lib/inanepain/view` and note findings in `TODO.taskpaper`.
- Move `AbstractController`, `RequestAwareAttribute` and `Event/*` with `declare(strict_types=1)` and PHPDoc.
- Delete `src/Mvc/AbstractController.php` and the old `src/Application` copies.
- Add unit tests for the events and the controller.

### ✓ Step 3: Update the application to the new namespaces and verify
The app runs against the library.

- Update the imports in `src/Application/Web.php`, `src/Web/MainController.php` and any other controllers.
- Run the full PHPUnit suite.
- Smoke-test `php bin/inane-fw` and the web server home page.

### ✓ Step 4: Extract base Web and Console applications
`Knot\Application\Web` and `Console` extend library base classes.

- Create `AbstractApplication`, `AbstractWeb`, `AbstractConsole` in `lib/inanepain/mvc/src/Application` from the generic parts of `Web.php` and `Console.php`.
- Make constructors protected, drop `final` from `Web`, keep singleton accessors in `Knot` classes.
- Reduce `Knot` classes to overrides (session, router, site-specific handlers).
- Add unit tests for the base classes, then run PHPUnit, `php bin/inane-fw` and the web home page.

### ✓ Step 5: Create the documentation source for inanepain/mvc
`lib/inanepain/mvc/doc` has the same structure as `routing/doc`.

- Create `doc/readme/index.adoc` (header attributes with `tagConfig`, `pkg-vendor`/`pkg-name`, includes of parts) and copy `icon.png` to `doc/readme/`.
- Add `doc/readme/part/`: `install`, `controller`, `events`, `applications` (AbstractApplication, AbstractWeb, AbstractConsole, WebContext/RequestContext), `usage` (extending Knot Web/Console).
- Create `doc/changelog/index.adoc` and `doc/changelog/release/0.0.0.adoc` and `0.1.0.adoc`.
- Make the root `README.adoc` and `CHANGELOG.adoc` include the doc source if routing does so, then check with `asciidoctor-reducer`.