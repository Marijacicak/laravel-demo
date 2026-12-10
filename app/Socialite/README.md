# Keycloak OAuth Flow

## How It Works

1. **Browser**: User clicks "Login with Keycloak"
2. **Laravel** (`/auth/keycloak/redirect`): Redirects to Keycloak's auth endpoint (KeycloakController)
3. **Keycloak**: User logs in, redirects back with auth code
4. **Laravel** (`/auth/keycloak/callback`): Exchanges code for token, fetches user info (KeycloakController)
5. **Database**: User auto-created or linked by email, logged in
6. **Dashboard**: Redirects to `/dashboard`

## Files Involved

### Configuration
- **`config/services.php`**: Keycloak URL, realm, client ID/secret
- **`.env`**: Runtime values (base URL, internal URL for Docker, credentials)

### Controllers
- **`app/Http/Controllers/Auth/KeycloakController.php`**:
  - `redirect()` → initiates OAuth flow
  - `callback()` → handles token exchange, creates/links user

### Provider
- **`app/Socialite/KeycloakProvider.php`**: Custom Keycloak OAuth provider
  - Extends `socialiteproviders/keycloak`
  - Separates browser URL (`localhost:8080`) from Docker internal URL (`keycloak:8080`)
  - Used by `AppServiceProvider` to register with Socialite

### Model
- **`app/Models/User.php`**: Added `keycloak_id` column
  - Tracks which Keycloak user is linked to this local user

### Routes
- **`routes/auth.php`**:
  - `GET /auth/keycloak/redirect` → `KeycloakController@redirect`
  - `GET /auth/keycloak/callback` → `KeycloakController@callback`

### UI
- **`resources/js/pages/auth/Login.vue`**: "Login with Keycloak" button

### Database
- **`database/migrations/2026_12_08_093459_alter_users_table_for_keycloak.php`**:
  - Made `password` nullable (OAuth users have no local password)
  - Added `keycloak_id` column (unique key to identify Keycloak users)

## Key Logic

**On first login**: User logs in via Keycloak → app checks if `keycloak_id` exists → if not, checks if email exists → auto-links or creates new user → logs in

**On subsequent login**: User logs in via Keycloak → app finds user by `keycloak_id` → logs in directly

## Docker Networking

Inside Docker, `localhost:8080` doesn't work. The custom provider uses:
- **Browser**: `http://localhost:8080` (for redirects from browser)
- **Server-side**: `http://keycloak:8080` (Docker service name)

This prevents token issuer mismatches between browser and server.

Analogy: Keycloak is the bank. Socialite is your app's representative who talks to the bank, follows the OAuth protocol, and handles the paperwork.

You need both:

Keycloak validates credentials and issues tokens
Socialite knows how to talk to Keycloak properly (builds URLs, makes calls, handles security)