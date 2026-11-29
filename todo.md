# TODO

A running checklist for MarkBase. Keep this in sync as work lands.

## Legend

- [ ] not started
- [~] in progress
- [x] done

## Setup & tooling

- [x] Containerized dev stack (Podman + Compose)
- [x] One-command `setup.sh` bootstrap
- [x] DB schema auto-loaded on first start
- [x] README with quick start, API flows, and CSS class reference
- [ ] Seed script for a demo user + sample documents
- [ ] Makefile / task runner shortcuts (up, down, test, rebuild)

## Backend / API

- [ ] Request rate limiting on auth endpoints
- [ ] Input size limits enforced consistently across endpoints
- [ ] Automated API integration tests (curl/PHP) in `test/`
- [ ] Consistent error payload schema across all endpoints
- [ ] Document ownership checks audited for every route

## Frontend

- [ ] Fill in the bare `css/` stylesheets (per the class reference)
- [ ] Split remaining inline styles/markup if any
- [ ] Loading/empty/error states for the documents list
- [ ] Confirm dialog before deleting a document
- [ ] Keyboard accessibility pass (focus, labels, ARIA)

## Docs

- [ ] Add screenshots / GIF of the main flow
- [ ] API request/response examples per endpoint
- [ ] Contribution guide

## Notes

- The container DB is separate from any host MySQL; schema lives in
  `database/schema.sql`.
- `vendor/` is git-ignored and stored in a named volume inside the container.