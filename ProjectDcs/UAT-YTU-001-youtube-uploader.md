# UAT-YTU-001 — YouTube uploader library

@BABOK Related: UC-YTU-001, UC-YTU-002, BR-YTU-001

| ID | Scenario | Expected |
|---|---|---|
| UAT-YTU-001-001 | Build auth URL | URL contains required OAuth params/scope/state |
| UAT-YTU-001-002 | Exchange code | Tokens persisted for scope key |
| UAT-YTU-001-003 | Refresh token | Expired token refreshed and saved |
| UAT-YTU-001-004 | Upload video | Returns YouTube video ID/URL; privacy private by default |
| UAT-YTU-001-005 | Missing token | Clear error, no upload attempt |

Status: Draft (automated unit tests in TDD; live YouTube API manual).
