# FR-YTU-002 — Token exchange, refresh, and storage

@BABOK Related: BR-YTU-001, UC-YTU-001

## Requirement
The library shall exchange an authorization code for tokens, persist them via `TokenStoreInterface`, and refresh access tokens when expired.

## Acceptance Criteria
1. Exchange code stores access+refresh token, expiry, scope owner key.
2. Refresh uses stored refresh token and updates stored access token/expiry.
3. No refresh token loss on refresh response omitting refresh_token.
4. Storage key is caller-provided (company/user scope).

## Tests
`tests/Unit/OAuthServiceTest.php`, `tests/Unit/TokenManagerTest.php`
