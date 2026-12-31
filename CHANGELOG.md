# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Initial documentation structure with CHANGELOG, CONTRIBUTING, and SECURITY policies
- The Robit Handloom storefront theme (`themes/robit`): colours, English and Amharic fonts, header, mobile
  menu, footer, product card, and picture and film components. See `docs/robit/THEME.md`. New databases
  start with it; an existing channel keeps its theme until it is changed under Stores → Channels.

### Changed
- Enhanced project documentation and specifications

### Security
- The REST API returns an explicit list of fields to shoppers instead of whole records, and collections
  list only the products the storefront lists. Staff responses are unchanged.

### Fixed
- The cart and checkout fit a phone screen instead of running off the right edge.
- Checkout shows the chosen delivery price beside "Shipping" instead of over it.
- Queued jobs and back-in-stock emails wait for the database transaction to commit, and are dropped when
  it rolls back.

### Removed
- The four Warranty and Claims packages (`liberusoftware/module-ecommerce-warranty-and-claims` and its
  `-api`, `-filament` and `-livewire` adapters) and their git submodules. Nothing in the application used
  them, and as submodules with local path repositories they broke installation from a plain clone.

  **Existing installations:** fresh installs no longer create the module's tables, but databases that
  already ran its migration keep nine empty-unless-used tables — `warranty_terms`, `warranty_providers`,
  `warranty_registrations`, `warranty_claims`, `warranty_claim_events`, `warranty_scans`,
  `warranty_labels`, `warranty_manifests` and `warranty_exceptions` — and the
  `2026_09_07_000000_create_warranty_and_claims_tables` row in `migrations`. Their foreign keys reference
  only each other, so they affect nothing else. Nothing drops them automatically; check they hold no
  data you need before removing them by hand.
