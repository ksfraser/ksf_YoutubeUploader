# UC-YTU-002 — Upload large video

@BABOK Related: BR-YTU-001

## Actors
Calling application/service

## Preconditions
- Valid token exists for selected scope.

## Main Flow
1. Caller submits file path + metadata + scope key.
2. Library ensures valid access token (refresh if needed).
3. Library performs resumable upload to YouTube.
4. Library returns video ID/URL.

## Postconditions
- Video exists on YouTube with requested privacy.

## Tests
UAT-YTU-001-002
