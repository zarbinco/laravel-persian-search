# Changelog

## 1.2.0

- Add opt-in native token-prefix and literal substring ranking over existing
  normalized search fields. Whole-token matches stay ahead of partial matches
  in the same field, and prefixes rank ahead of substrings.
- Add opt-in precedence for whole-field exact matches. Existing title-first
  defaults and custom tier scores remain compatible with previously published
  or cached configuration.
- Use the existing locale-aware normalization and document index for both
  options. Upgrading from v1.1.1 requires no package migration, reindex, or
  correction dictionary rebuild.
- Include the PHPStan 2.3.7 compatibility fixes from the package base revision.

## 1.1.1

- Require `zarbinco/laravel-persian-core` `^1.0`.
- Shorten MySQL index names for search dictionaries and contextual n-grams.
- Add a maintainer roadmap that separates the intended `v1.1.0` baseline from
  deferred transliteration, mixed-language composition, performance hardening,
  database certification, and research work.

## 1.1.0

- Add opt-in multilingual real-word contextual correction for valid dictionary
  terms using bounded symmetric-delete/phonetic candidates, unigram and bigram
  evidence, capped eligible-result comparisons, deterministic confidence and
  advisory decisions, structured provenance, neutral analytics extension
  points, staged n-gram rebuilds, readiness diagnostics, and an additive
  package migration.
- Fix contextual correction to compare gain with each retained parent, admit
  high-priority contextual variants into full collections without breaking
  lineage, rank bounded candidates globally across supported non-semantic
  parents, keep result-count/n-gram flags independent, block approximate
  auto-apply advice, and track per-locale dictionary/n-gram generations.
- Fix full-capacity contextual insertion to deduplicate by locale and query
  before victim selection, restrict fail-soft evidence reads to genuinely
  missing configured tables, treat successful zero-row n-gram generations as
  ready, and remove obsolete locale metadata after full rebuilds.
- Fix advanced correction to compose bounded dictionary-accepted phonetic
  changes across multiple tokens, chain spelling-derived parents while
  retaining complete provenance, and apply merge limits after dictionary
  acceptance so invalid earlier adjacent pairs cannot hide valid later merges.
- Add opt-in locale-profile phonetic correction and bounded dictionary-backed
  one-token splitting/adjacent-pair merging with built-in conservative Persian
  and English profiles, one-query candidate validation, typed transformation
  chains, keyboard-derived provenance, effective suggestions, readiness
  diagnostics, extension contracts, and no additional schema.
- Add opt-in multilingual typo correction for insertion, deletion, substitution, and adjacent transposition errors using a document-derived symmetric-delete dictionary, weighted Unicode Damerau-Levenshtein verification, bounded query variants, typed correction provenance, effective Did You Mean evidence, package migrations, build/status commands, and public APIs.

- Remove Laravel 11 and earlier support; require Laravel 12 on PHP 8.2+ from
  Illuminate 12.61.1 or Laravel 13 on PHP 8.3+ from Illuminate 13.12.0; pair
  Testbench 10/11 explicitly in lockless highest/lowest-secure CI; and keep the
  library lock file absent.
- Add immutable partial-failure reports for reindex routing and prune deletion,
  including completed, failed, and unprocessed counts in safe human and JSON
  command output.
- Correct public feature, command, compatibility, and package-boundary
  documentation.
- Make prune limits fail closed, track authoritative ownership per partition,
  report maintenance locks truthfully across supported Laravel versions, use
  collision-free doctor probes, validate queue readiness without dispatch, keep
  disabled dependency resolvers lazy, and redact unsafe operational failures.
- Add explicit provider-aware source enumeration, bounded sync/queue reindexing, shared maintenance locking, authoritative dry-run-first pruning, read-only status, deterministic doctor diagnostics, typed exit codes, and JSON output.
- Persist authoritative provider ownership on search documents and include it in semantic hashing and persistence verification.
- Add release CI across the supported PHP/Laravel matrix plus security, contribution, operations, and release-readiness documentation.
- Enforce sequential dependency resolver policy lists, accept empty dependency sections as defaults, order cached registrations with binary comparisons, harden resolver diagnostics, and cover the complete dependency-to-queue path.
- Make lifecycle queue uniqueness provider-aware, isolate every dependency resolver snapshot, cache stable resolver metadata, reject conflicting fallback references, and validate dependency policy consistently during boot.
- Add dependency-aware source reindexing with detached before/after snapshots, foreign-key movement unions, bounded deterministic fanout, exact dependency-connection commit scheduling, and shared current-state sync/unique-queue routing.
- Require presented-result DTOs to carry persisted search-index records and enforce exact matched-document/rank/bridge locale agreement.
- Make material-result suggestion evidence exclusive of strictly better-tier evidence and reject list-shaped suggestions configuration.
- Verify locale-counterpart rows with exact PHP locale/partition/source-key comparisons after bound SQL lookup, independent of database collation.
- Reject duplicate exact counterparts, redact raw source keys from conflict diagnostics, and centralize collision-safe pair identities.
- Enforce policy-constructor bounds plus bridge configuration shape, reason-specific suggestion evidence, presented status semantics, and result/bridge locale consistency.
- Validate and cache the complete variant-family graph before candidate work, short-circuit searches without keyboard roots, and evaluate each candidate/variant pair once.
- Add batched exact-locale presentation bridging with strict source identity, active-counterpart fallback, deterministic post-bridge deduplication, and result provenance metadata.
- Evaluate evidence-based keyboard-correction suggestions before presentation bridging, including keyboard-synonym lineage, integer effectiveness thresholds, and exact-window safeguards.
- Share one retrieval, ranking, suggestion, and bridge execution pipeline across results, pagination, previews, and source-type groups.
- Count totals and facets, slice pages, diversify previews, group, and hydrate against deduplicated presented documents while preserving matched rank evidence.
- Persist the validated Laravel source-connection name as semantic search-document data and hydrate selected Eloquent results from that exact connection.
- Prevent same-class and same-key hydration collisions across source databases by batching and mapping on connection plus model key name.
- Centralize exact empty outputs so every non-searchable public search surface skips expansion, drivers, ranking, hydration, and SQL while reporting configured limits consistently.
- Expose known/returned group totals, configured group capacity, and group-list completeness separately from candidate-window count exactness.
- Validate public result-window, page, preview, facet, result, and group metadata invariants before serialization.
- Added immutable ranked result windows with explicit exact/inexact known totals and typed truncation reasons.
- Applied result limits, offsets, and page slicing only after professional ranking, with truthful page metadata and truncated-window guards.
- Added optional conjunctive source-type, partition, and locale facets counted over the full ranked window, plus derived source-type counts.
- Added deterministic source-type grouping and a two-pass diversity preview that preserve global ranking order.
- Deferred Eloquent hydration until final selection and batch selected IDs by model class and connection while retaining virtual results.
- Compare arbitrary-size numeric search-document identities without PHP integer overflow and preserve a strict final ordering for textual numeric variants.
- Make ranked-candidate deduplication retain the semantically better duplicate while preserving the first equal rank.
- Removed obsolete optional-score query state so `results()`, `get()`, and `first()` share one professional-ranking path.
- Replaced additive basic scoring with a deterministic professional ranking engine over bounded candidate collections.
- Added fourteen fixed semantic tiers from exact title through content any-token, with strict validated diagnostic scores.
- Added token-aware title prefix, contiguous phrase, all-token, and any-token matching with integer coverage.
- Evaluate every candidate-matched query variant, selecting semantic quality before variant priority and preserving winning provenance.
- Added stable PHP tie-breaks with document priority late in the sequence and structured rank metadata on every result.
- Added bounded, deterministic candidate plans and a dedicated database candidate driver before PHP ranking.
- Made substring SQL literal and parameterized with `LIKE ? ESCAPE '!'`, including explicit `%`, `_`, and escape-character handling.
- Added exact PHP match verification, deterministic match evidence, and primary-key candidate deduplication across fields, terms, and variants.
- Added strict candidate term, per-variant row, and global unique-candidate limits with one query per retained variant.
- Preserved exact active, locale, partition, and source-type filters on the configured search-index connection, with SQLite execution and MySQL/PostgreSQL grammar coverage.
- Acquire Laravel's real unique-job lock before lifecycle queue dispatch, suppress pending duplicates, and release the lock when a queue push fails.
- Push lifecycle jobs with `beforeCommit()` so the captured source connection remains the only automatic transaction boundary.
- Prepare custom provider references before deletion and dispatch only after a successful `deleted` event.
- Reject Unicode edge whitespace plus control and formatting characters in explicit queue routing names.
- Added transaction-aware Eloquent lifecycle synchronization that waits for the source connection's outermost commit and discards work on rollback.
- Added synchronous and queued lifecycle execution with strict typed configuration, queue routing, retries, backoff, timeout, and unique-until-processing jobs.
- Added immutable, queue-safe Eloquent locators and current-state write-PDO reloads so delayed work converges across updates, deletes, restores, repeated delivery, and soft-delete policy.
- Reduced automatic model hooks to one synchronization per `saved` or `deleted` event while keeping explicit indexing and deletion APIs immediate.
- Verify reloaded persisted semantic fields for replacement and direct indexing, including hash-matching unchanged rows, canonical payloads, and storage-normalized source timestamps.
- Attribute direct first-create race recovery to the configured search-document insert and rethrow unrelated or post-insert listener uniqueness failures.
- Add focused semantic mismatch diagnostics that list field names without exposing stored or incoming values.
- Treat Eloquent-cancelled index creates, updates, and deletes as transactional persistence failures and verify the final source identity snapshot before commit.
- Add a dedicated leading `source_key` index for deterministic source conflict and locking lookups.
- Make direct single-document indexing transactional and tolerant of concurrent first-create identity races without deleting sibling documents.
- Harden persistence and source-conflict diagnostics against unsafe identity control and formatting characters.
- Made provider-based source indexing an atomic complete-snapshot replacement on the configured search-index connection.
- Added exact created, updated, unchanged, stale-deleted, incoming, and final source-index results.
- Added deterministic source-row locking, persisted source-identity conflict detection, and bounded transaction retries over prevalidated sets.
- Preserved true hash-based no-op writes and single-document sibling-safe upserts while cleaning omitted locales, partitions, and empty source snapshots.
- Updated model synchronization and reindex reporting to use the same atomic replacement path.
- Made provider-key validation and diagnostics Unicode-aware, rejecting control, formatting, and edge-whitespace characters.
- Isolated fallback searchable-relation declarations from custom-provider model rebuilds.
- Made custom fresh deletion use the exact source reference from the validated document set without resolving it again.
- Enforced canonical, stable provider keys and added key-specific registry lookup errors.
- Made enumerator-driven rebuilds validate, clean, and reindex each current custom-provider source while preserving global fallback cleanup.
- Added accurate custom-source deletion accounting and a warning for custom-provider sources that cannot be enumerated from the model query.
- Added container-resolved search document providers for custom Eloquent and non-Eloquent sources.
- Added immutable source references and validated, ordered multi-document sets across locales and partitions.
- Routed source indexing, source deletion, and model lifecycle synchronization through deterministic provider resolution.
- Added the built-in Eloquent fallback provider with explicit `loadMissing()` relation declarations and chunked reindex eager loading.
- Added `documentsFor()`, `indexSource()`, `deleteSource()`, and `providerFor()` source APIs.
- Made source synchronization report source and document counts separately when providers yield multiple documents.
- Made English-to-Persian correction faithful to Windows Persian base and Shift key states.
- Made synonym expansion lazy so the configured variant limit also bounds generated work.
- Deduplicated synonym token candidates before normalization and semantic query-locale outputs before yielding.
- Replaced loose query candidates with immutable, locale-aware query variants and bounded deterministic expansion.
- Added typed English-to-Persian keyboard correction metadata with a complete authoritative map, including backslash to `پ`.
- Added validated, exact-locale, one-way synonym dictionaries with token-boundary and phrase replacement.
- Added `PersianSearch::expandQuery()` diagnostics and per-variant locale database execution with typed result provenance.
- Added typed query policies, stable query statuses, and immutable processed-query diagnostics.
- Added Unicode-safe query length enforcement, token eligibility filtering, and configurable truncation or rejection.
- Added `PersianSearch::processQuery()` and the fluent `query()` API while retaining `search()` as an alias.
- Short-circuited non-searchable queries before expansion, driver access, ranking, SQL, or model hydration.
- Added a contract-driven locale-aware text pipeline for safe value conversion, HTML sanitization, normalization, and Unicode tokenization.
- Added the immutable `PreparedSearchText` result and public `PersianSearch::prepareText()` utility.
- Routed Eloquent document fields and generated query variants through the shared pipeline.
- Kept Persian normalization delegated to Persian Core while adding conservative English and generic locale behavior.
- Replaced the experimental model-first index with document-first identities and storage.
- Added virtual documents, partitions, localized identities, deterministic hashes, and optional Eloquent hydration.
- Separated raw display values from normalized searchable fields.
- Updated the Eloquent adapter, database search driver, result objects, and maintenance commands.

## 1.0.0

- Added Persian-aware Eloquent searchable models.
- Added database-backed search document indexing.
- Added database search driver.
- Added relevance-ranked results.
- Added query expansion.
- Added configurable synonyms.
- Added wrong-keyboard typing correction.
- Added indexing and maintenance console commands.
