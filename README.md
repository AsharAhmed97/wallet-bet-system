# Wallet & Bet Placement System

## Setup
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. Configure DB in `.env`
5. `php artisan migrate --seed`
6. `php artisan serve`

## Assumptions / Design Decisions
- No auth implemented (out of scope per spec) — `user_id` passed directly in request body/query.
- Settlement requires `winning_user_ids` in the request, since the spec's endpoint didn't specify how winners are identified.
- Losing bets are marked `lost` during settlement (not explicitly required, added for completeness).
- Concurrency test simulates sequential calls to prove locking logic; see test comments for details on why true parallel HTTP testing wasn't used.

## API Endpoints
- GET /api/wallet/balance?user_id=1
- POST /api/wallet/deposit
- POST /api/bets
- POST /api/admin/matches/{id}/settle

## Tests
php artisan test