# FR-YTU-001 — OAuth config and authorization URL

@BABOK Related: BR-YTU-001, UC-YTU-001

## Requirement
The library shall accept OAuth config (client id/secret, redirect URI, scopes) and produce a Google OAuth2 authorization URL with required params.

## Acceptance Criteria
1. URL includes client_id, redirect_uri, response_type=code, scope, access_type=offline, prompt=consent (configurable).
2. State value is accepted/preserved.
3. Missing required config throws/returns validation error.

## Tests
`tests/Unit/OAuthServiceTest.php`
