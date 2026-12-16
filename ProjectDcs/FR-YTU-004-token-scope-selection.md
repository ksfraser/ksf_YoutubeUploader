# FR-YTU-004 — Token scope selection contract

@BABOK Related: BR-YTU-001, UC-YTU-002

## Requirement
The library shall support caller-selected token scope keys so callers can implement company-wide vs per-user token policy.

## Acceptance Criteria
1. Upload accepts an explicit token scope key/owner id.
2. No FrontAccounting/RBAC logic inside library.
3. Missing token for scope yields explicit error.

## Tests
`tests/Unit/YoutubeUploadServiceTest.php`
