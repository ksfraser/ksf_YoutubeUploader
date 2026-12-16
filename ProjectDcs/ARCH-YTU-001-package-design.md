# ARCH-YTU-001 — ksf_YoutubeUploader design

## Goal
Small, testable business-logic package with no FA dependency.

## Decision
Use official `google/apiclient` (Google API PHP client) for OAuth2 and YouTube Data API v3 resumable upload. Do not reimplement OAuth/YouTube protocol.

## Components
- `OAuthConfig` (DTO/value object)
- `TokenSet` (access/refresh/expiry/scope)
- `Contracts/TokenStoreInterface` (get/save/delete by scope key)
- `Contracts/YoutubeApiClientInterface` (thin seam over Google client for tests)
- `GoogleYoutubeApiClient` (adapter using `google/apiclient`)
- `YoutubeUploadService` (business orchestration: validate, pick token scope key, upload, return URL/id)

## Token scope
Caller passes scope key (e.g. `company:1` or `user:1:42`). Library does not know RBAC.

## Notes
- No secrets logged.
- Privacy default `private`.
- Large-file upload uses resumable upload via Google client.
