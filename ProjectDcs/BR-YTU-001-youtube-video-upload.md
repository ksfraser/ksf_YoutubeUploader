# BR-YTU-001 — Upload large videos to YouTube via API

@BABOK Related: UC-YTU-001, UC-YTU-002

## Status
Draft

## Statement
The system shall provide reusable business logic to upload videos to YouTube using OAuth2, returning a stable video URL/ID for storage by callers.

## Rationale
Large video files exceed practical web/PHP upload/storage limits. YouTube hosting avoids local storage pressure while keeping private videos accessible by link.

## Acceptance Criteria
1. Library builds OAuth2 authorization URL for YouTube upload scope.
2. Library exchanges auth code for tokens and refreshes expired tokens.
3. Library uploads a video file via resumable upload and sets privacy (default private).
4. Library returns video ID and URL on success; structured error on failure.
5. Token storage is abstracted (caller provides store keyed by scope owner).

## Relationships
**Use Cases:** UC-YTU-001, UC-YTU-002
**Requirements:** FR-YTU-001..FR-YTU-004
**Tests:** UAT-YTU-001; `tests/Unit/*`
