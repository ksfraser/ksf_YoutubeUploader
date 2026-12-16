# ksf_YoutubeUploader Requirements

## Scope
Business-logic library for uploading videos to YouTube using OAuth2 tokens. No FrontAccounting dependencies.

## Documents
- BR-YTU-001-youtube-video-upload.md
- FR-YTU-001-oauth-config-and-auth-url.md
- FR-YTU-002-token-exchange-refresh-storage.md
- FR-YTU-003-resumable-video-upload.md
- FR-YTU-004-token-scope-selection.md
- UC-YTU-001-connect-youtube-account.md
- UC-YTU-002-upload-large-video.md
- UAT-YTU-001-youtube-uploader.md
- ARCH-YTU-001-package-design.md

## Traceability
| Requirement | UC | UAT | Tests |
|---|---|---|---|
| BR-YTU-001 | UC-YTU-001, UC-YTU-002 | UAT-YTU-001 | Unit/Integration tests in `tests/` |
