# AI Internal Linking Engine Plugin (Week 1)

## Overview
This plugin is the Week 1 production-minded foundation for the AI Internal Linking Engine.

Implemented in Week 1:
- plugin bootstrap, loader architecture, activation/deactivation hooks
- local table schema creation through `dbDelta`
- admin menu with Dashboard, Suggestions, and Settings pages
- settings storage for SaaS base URL and license key
- site registration flow to backend (`/v1/sites/register`)
- local site connection state persistence (`wp_aiil_site`)
- sync log persistence for registration outcomes (`wp_aiil_sync_log`)

Intentionally deferred to Week 2+:
- content extraction/scanning
- content synchronization pipelines
- embeddings, similarity search, suggestion generation
- link insertion, rollback logic execution paths
- billing and entitlement enforcement

## Local Installation (Plugin)
1. Copy `ai-internal-linking/` into your WordPress plugins directory.
2. Activate **AI Internal Linking Engine** in wp-admin.
3. Open **AI Linking -> Settings**.
4. Set:
   - SaaS Base URL (example: `http://localhost:8000`)
   - License Key (any non-empty value for local testing)
5. Click **Register Site**.

## Local Tables Created on Activation
- `wp_aiil_site`
- `wp_aiil_page_state`
- `wp_aiil_suggestion`
- `wp_aiil_apply_log`
- `wp_aiil_sync_log`

## Registration Flow
1. Admin submits settings form.
2. Plugin sends `POST {base_url}/v1/sites/register` using WP HTTP API.
3. Backend returns `site_id`, `site_token`, `plan_tier`, `connection_status`.
4. Plugin stores registration state in `wp_aiil_site` and updates status card.

## Security Notes
- capability checks via `manage_options`
- nonce validation on settings action
- sanitized settings inputs
- token stored encrypted when OpenSSL is available (fallback to base64 encoding)
- masked license key saved locally
