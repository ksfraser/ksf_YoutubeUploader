# FR-YTU-003 — Resumable video upload

@BABOK Related: BR-YTU-001, UC-YTU-002

## Requirement
The library shall upload a local video file using YouTube resumable upload and return video metadata.

## Acceptance Criteria
1. Initiates resumable session with metadata (title/description/privacy/status).
2. Uploads file bytes (chunked/streamed) with content type.
3. Default privacy is `private`.
4. Returns videoId and canonical watch URL.
5. API errors surface as structured exceptions/results.

## Tests
`tests/Unit/YoutubeUploadServiceTest.php`
