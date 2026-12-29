---
sessionId: session-261229-215036-ncpi
---

# Requirements

### Login and enrolment
- Require a password followed by a six-digit authenticator code before granting a user session.
- Use the existing `users.token` secret for accounts with a non-empty token, including the existing public default as requested.
- For a null or empty token, show a locally generated QR code after password verification. Save the new secret only after its authenticator code is confirmed.
- Reject invalid codes, malformed stored tokens, expired challenges and failed enrolment without signing in.
- Allow null tokens in the database, matching the updated user class. Migrating an existing database preserves all existing token values.

### Security boundaries
- Keep pending enrolment secrets server-side, out of URLs and logs; serve login and QR responses with `Cache-Control: no-store`.
- Require HTTPS in deployment and apply CSRF protection to both steps.
- The accepted public default is a known shared secret and substantially weakens the second factor; document this explicitly.

# Technical Design

### Current implementation
`src/Web/UserController.php` currently calls `Knot\Session\Authenticator` and immediately sets `UserSession::uid`. `src/Db/Entity/UserAbstract.php` now defaults `token` to null and exposes it as `?string`, while `source/database/inane-fw/main/users.sql` has no token default and still declares the column `NOT NULL`. `AbstractTable::insert()` explicitly writes entity values, so these changes currently conflict. Older databases may retain the former public default. `Inane\Auth\TwoFactor\Token` generates secrets and local QR images; `OneTimePin::fromTokenKey()` and `verifyOTP()` verify codes. The library accepts four time steps either side of the current one and does not prevent reuse.

### Design
- Keep the existing guest-accessible `/login` route and form conventions. After password verification, regenerate the session and create a five-minute pending challenge containing the user ID, phase and, only for enrolment, the newly generated secret. Do not retain the password or set `uid`.
- On the second POST, validate CSRF and a six-digit **string** so leading zeroes survive. Reload the user, check the pending challenge and verify against the current stored token, or against the pending secret for enrolment. Treat only null and empty strings as unenrolled; reject malformed or too-short non-empty secrets without implicitly generating replacements.
- For enrolment, use `Token` with the account name and `getImageBase64()`; keep the same pending secret across retries. Confirm it before an atomic, parameterised update conditioned on the user ID and `(token IS NULL OR token = '')`. If another request has enrolled the user, clear the challenge and restart login.
- Make password rehashing a targeted conditional update rather than `UsersTable::update()` of the whole entity, so concurrent password upgrades cannot overwrite an enrolled token. Treat a failed conditional password update as a failed authentication.
- Add database-backed, per-user OTP attempt limiting shared across sessions: five failures trigger a 15-minute lock; starting another challenge or expiry of a challenge does not reset it. Update counters atomically and clear them on successful verification or lock expiry. Fail closed if the limiter is unavailable.
- On successful verification, clear the pending challenge and CSRF value, regenerate the session again, then set `uid` and preserve the existing welcome redirect. Challenge expiry, logout and terminal enrolment failure clear pending secrets; a retryable invalid code retains the same secret until the challenge expires.

### Files and contracts
- Modify `src/Web/UserController.php`, `src/Session/Authenticator.php`, `src/Db/Table/UsersTable.php`, `views/pages/User/login.phtml`, and `views/partials/login.phtml`; add focused session/limiter components or templates as needed.
- Add a targeted `UsersTable` operation for conditional token enrolment and one for conditional password rehashing; each returns success only when exactly one row changed.
- Modify `source/database/inane-fw/main/users.sql` to make `token` nullable with no shared default; retain the updated nullable `UserAbstract` contract. Add a limiter table definition and an explicit SQLite migration under `source/database/inane-fw/migrations/`. Migrate both the old shared-default and updated non-null schema variants to the nullable schema, preserving user rows, token values, indexes, triggers and foreign-key relationships.
- Update `source/doc/readme/part/install.adoc`, `source/wiki/auth.wiki/Two-Factor-Authentication.md`, `source/doc/changelog/release/0.0.0.adoc` and generated root documentation. Document deployment, migration, QR enrolment and risks without usage examples.

```mermaid
graph LR
Password --> Authenticator
Authenticator --> Pending
Pending --> OTP
Pending --> QR
QR --> OTP
OTP --> UsersTable
OTP --> Limiter
OTP --> Session
```

### Constraints and risks
- Retain the library's existing time window and verification behaviour; it does not prevent reuse of an accepted code within that window. Document that residual risk and the shared-default risk.
- New PHP code targets PHP 8.6 and uses strict typing; do not silently change the `composer.json` requirement.

# Testing

- Extend `tests/Application/AuthenticatorTest.php` with a realistic nullable `token` column and retain password-hash upgrade coverage; test concurrent token/password updates.
- Add automated login and enrolment tests for valid and invalid codes, leading zeroes, null, empty and malformed secrets, QR confirmation, the public-default token, race conditions, challenge expiry, logout and CSRF failure.
- Verify only a completed OTP step sets `uid`, the pending secret is cleared, QR responses are not cacheable, and per-user lockout persists across sessions and expires correctly.
- Test the fresh SQLite schema and migration from both previous schema variants, including insertion of a default `User`, preservation of existing tokens and schema objects, and atomic enrolment from both null and empty tokens.
- Run focused PHPUnit tests and `./vendor/bin/phpunit -c phpunit.xml`; build documentation with `composer run --no-interaction build`. Check available static analysis tools and report any unavailable tools.

# Delivery Steps

### ✓ Step 1: Prepare token storage and attempt limiting
User records support race-safe token enrolment and persistent OTP attempt limits.

- Make `users.token` nullable with no shared default in the fresh SQLite schema, matching the updated `UserAbstract` null default.
- Add the limiter table and an explicit migration from both non-null schema variants, preserving existing token values and schema objects.
- Add parameterised conditional token and password update operations to `UsersTable` and use the latter for password upgrades.
- Add SQLite tests for null-token insertion, migration, targeted updates, concurrency and atomic per-user lockout.

### ✓ Step 2: Require OTP before granting a session
A valid password starts a temporary challenge rather than signing the user in.

- Update `UserController` and session handling to create and expire pending challenges, regenerate session IDs and retain CSRF protection.
- Verify six-digit codes against existing non-empty tokens using `Inane\Auth\TwoFactor\OneTimePin` and the shared attempt limiter; route null and empty tokens to enrolment.
- Set `uid` only after successful verification; handle failures, malformed tokens, logout and expired challenges safely.
- Extend authentication and login tests for password upgrades, OTP validation, lockout and session transitions.

### ✓ Step 3: Add QR enrolment and two-step forms
Users with a null or empty token can scan and confirm a new authenticator secret before login.

- Generate and retain one pending `Token` secret and render its local QR image after password verification.
- Confirm the submitted OTP before conditionally saving the secret only while the stored token is null or empty; restart safely if another request enrols first.
- Update login templates for accessible password, OTP and QR states, CSRF fields and no-store responses.
- Test null and empty-token enrolment, retries, concurrent enrolments, secret cleanup and existing public-default behaviour.

### ✓ Step 4: Document rollout and validate the flow
Operators have migration and security guidance, and the updated login is verified.

- Update installation documentation, the authentication wiki and the current development changelog; regenerate root documentation.
- Explain HTTPS, nullable-token migration and enrolment, migration order, the public-default risk, the library's time window and its lack of replay prevention.
- Run focused and aggregated PHPUnit suites and the documentation build; report unavailable static analysis tools or other validation limitations.