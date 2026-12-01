# BBL staging release approval — 2026-11-30

**Decision: deployment pending founder approval.** PR #5 is the sole release candidate on `codex/bbl-source-recovery-integration` in `rgollhofer-wq/Answer-Engine-`. No production writes, deployment, merge, new live lead, notification send or paid AI call was performed during this reconciliation. LocalParts is outside this work.

## Release identity and consolidation

The final reconciliation commit and its CI run are recorded in PR #5 and the accompanying local release package. The two runtime payload files are unchanged from `f97a207c7d63cef414d1b8d77e48093d1404472b`; this reconciliation adds tests and evidence, not a second implementation.

PR #4 (`287de47f4c4c320e1d9587bdb1b72a266215e3f7`) overlaps this release. Its demo, engine, JavaScript and CSS match PR #5. PR #5 supersedes its main plugin with default-disabled mail and its installer with canonical path/symlink checks. Forty-three additional PR #4 regression contracts are consolidated here; its duplicate route tests are superseded by the hardened route suite. Do not deploy both copies. PR #4's earlier live test remains historical evidence, not a new submission.

## Current environment reconciliation

All six staging plugin files were read from the authenticated WordPress editor and match the recovered staging manifest. Staging remains v0.4.1, so v0.4.2 is not deployed. Production's v0.3 main plugin also exactly matches the recovered source (SHA-256 `207663d2eda5f43b7df16bd1e29a3bd08dfa10cbf4a2c10be3c82d4cdfb22fca`). Only hashes and sanitized evidence are included; production source, credentials and customer records are not committed.

The production homepage's visible Sammy uses canned client-side replies: both “My water heater is leaking in Denver today” and “It is electric” returned a generic category/city suggestion. Its separate PHP AI endpoint was not invoked. The staging pilot is deterministic and preserves structured conversation memory; it is not advertised as a verified AI integration.

Fresh authenticated staging conversation at https://backedbylocal.com/backed-by-local/category/home-services/plumbing/:

| Turn | Observed result |
| --- | --- |
| My water heater is leaking. | Asks which city; Needs Clarification. |
| Denver, today. | No Verified Match; cannot promise help today; asks gas/electric/tankless. |
| It is electric. | No Verified Match; retains water-heater, denver-co, today-requested and electric. |

Both injected REST URLs use `/backed-by-local/index.php?rest_route=/bbl/v1/`; navigation is clone-scoped and the page declares `noindex,nofollow`. The signed-out staging gate was observed. Automated contracts verify exact URL/filesystem guards and administrator access. This is surface isolation, not a claim of independently verified database/infrastructure isolation. Previously identified root-relative links on the legacy clone homepage remain outside this patch; use the direct Sammy route and avoid legacy forms.

All six existing sponsorship placements rendered on staging `/?page_id=907` and their sample links stayed on that staging page. No sponsorship content or configuration changed.

## Lead and administrator verification

No new live submission was authorized or performed. Current staging Tools > BBL Sammy still displays historical synthetic lead `a542a06da9294740cd90d2bb`, created `2026-11-20T19:57:31+00:00`. Its stored conversation retains Denver/electric, consent version 1, no provider, No Verified Match, notification `failed`, and `delivery_verified=false`. This verifies durable readback of the earlier test, not a fresh write or successful delivery. The screenshot keeps the contact detail disclosure collapsed.

Local separate-process tests run the actual plugin with a file-backed WordPress boundary. They verify durable storage, repeat-request idempotency, same-ID admin rendering, consent, context, storage failure, and mail exceptions. Six notification modes cover absent/false/string-true flags, transport acceptance, rejection and exceptions. No test transport contacts an external service. A successful `wp_mail` result remains `accepted_unverified`, never proof of delivery.

Current staging mail settings select Default (none). The admin also reports SiteMailer/WP Mail SMTP conflict and a previous failed send. These are current displayed diagnostics, not new delivery attempts. Actual notification delivery is **unverified and blocked**. Choosing/configuring a single transport and approving a controlled recipient require a separate concrete configuration review. Keep mail disabled for this release. Later delivery acceptance requires a matching stored receipt, approved internal recipient inbox evidence (timestamp/message ID), and no customer/provider sends; transport acceptance alone is insufficient.

## Automated validation

Local PHP 8.4.28: **132 PHP checks passed** (23 engine, 14 plugin, 8 route, 8 persistence/admin, 36 notification, 43 consolidated recovery), plus **3 JavaScript tests**, PHP lint and JavaScript syntax. Four symlink cases cannot run under this Windows account; Linux CI must pass all four, giving **136 PHP checks**. Exact final-head CI is linked in PR #5 and the release package; do not substitute the earlier f97a207 run.

This validates the WordPress plugin boundary, not a real database or SMTP server. The separate Fastify backend's previously documented Prisma/TypeScript problems are unchanged and outside this WordPress release dependency path.

## Screenshots and limitations

Current actual desktop captures: [staging conversation](evidence/staging-desktop.jpg), [staging administration](evidence/staging-admin.jpg), and [sponsorships](evidence/staging-sponsorships.jpg). The conversation viewport measured 1396 pixels wide, with no measured horizontal document overflow. The capture framing is imperfect at its right edge; it is evidence of the existing page, not a polished responsive acceptance result.

**Mobile acceptance remains blocked.** The browser viewport API did not apply the requested 390-pixel width (measured width stayed 1396). Native resizing was stopped when Chrome reported active user input. A desktop image initially named mobile is excluded; no valid current mobile screenshot or mobile pass is claimed. Repeat a measured 390-pixel capture when browser control is available before approving demonstration readiness.

## Exact staging deployment procedure — approval required

1. Verify final PR head/CI and re-read all six live hashes against `recovered-staging-manifest.json`. Stop on drift. Confirm exact clone home URL and canonical `backed-by-local` filesystem root/index; refuse symlinks. Confirm mail flag absent or boolean false; if true, stop for a reviewed configuration change.
2. Back up only the two target files locally. Replace only `backed-by-local/wp-content/plugins/bbl-answer-engine-mvp/bbl-answer-engine-mvp.php` and `route.php` using the approved payload. No production writes, activation, database import, plugin installation, permalink flush or staging refresh.
3. Re-read the installed bytes and require the after hashes below. Do not submit until the disabled-mail version is verified.
4. In staging Tools > BBL Sammy run the scoped route installer. Existing matching loader should report already installed. Preserve unknown files and stop; do not overwrite them. The loader's `dirname(__DIR__, 3)` is correct; the fix rejects escaped roots/indexes rather than changing that depth.
5. Repeat the three-turn conversation. Only after explicit approval, submit one `Synthetic PR5 Tester`, `pr5-test@example.invalid`, blank phone, no provider, consent checked. Require a saved receipt with `notification=disabled` and `delivery_verified=false`; reload admin and match the same ID, intent, conversation and consent. No external mail should be attempted.
6. Recheck clone routes, anonymous gate, six sponsorship placements, and desktop/mobile screenshots. Stop on any failure and document actual outcomes before requesting any broader release.

| File | Before SHA-256 | After SHA-256 |
| --- | --- | --- |
| bbl-answer-engine-mvp.php | ffd1a0a2b7a80020ac892797e7847ab2f15616641b0d0a0cd2d31facd7108632 | 06b8a3f567c0f86a21b4c22a42b51aafb4a27268157a665e26499bd8d1cf4c91 |
| route.php | aed1c80de9eb8f24fb3724cff1bd61c8a03e825487f345946b3bb0e730a11ebb | 155b259a832ae5f51f9cb5972e773d3b466a4654e5fb593b2fe82dcb19bc2028 |

The package includes the exact payload, original rollback files and deployment manifest. Restore only those originals and verify before hashes if rollback is needed; do not restore databases or remove existing leads/sessions/routes. Stop submissions before rollback because restoring the old main plugin restores email attempts. For a route-only failure, restore only route.php and retain the disabled-mail main plugin.

## Outstanding dependencies and single approval request

- Founder: approve the staging-only patch and exactly one synthetic no-mail submission; deployment remains pending.
- Operator: verify installed hashes, scoped installer and fresh same-ID admin readback after approval.
- Browser availability: capture and inspect a real 390-pixel mobile view; current demonstration readiness is not fully signed off.
- Mail owner/founder: resolve competing transports and approve a controlled delivery test in a later reviewed configuration change. Notification delivery is not part of the no-mail release acceptance.
- Full infrastructure isolation and legacy homepage routing remain unverified/outside this two-file scope. Keep use on the guarded pilot route.

**Sam: approve the exact PR #5 reconciliation commit identified in the release package for the two-file staging-only update, scoped route installer, and one synthetic lead/admin verification with external email disabled?** This approval excludes merge, production changes, real leads, paid services and SMTP configuration/sends. It is required by the explicit founder deployment restriction; no action has been taken in anticipation of approval.
