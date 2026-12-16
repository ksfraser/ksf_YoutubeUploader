# UC-YTU-001 — Connect YouTube account (OAuth2)

@BABOK Related: BR-YTU-001

## Actors
Application admin/user (via calling app)

## Main Flow
1. Caller requests auth URL for scope key (company or user).
2. User consents in Google.
3. Caller passes code/state to exchange handler.
4. Library stores tokens for scope key.

## Postconditions
- Tokens stored for scope key and usable for uploads.

## Tests
UAT-YTU-001-001
