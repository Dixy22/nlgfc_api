# Filament 3 Timeout Fix (Maximum execution time of 30 seconds exceeded)

## Problem
While loading Filament admin pages, the app intermittently failed with:

- `Symfony\Component\ErrorHandler\Error\FatalError`
- `Maximum execution time of 30 seconds exceeded`

The stack traces pointed to compiled Blade files in `storage/framework/views`, but those were **symptoms** of slow request rendering (not the root cause).

## Root Cause Analysis
Key findings from profiling and log analysis:

1. Timeout errors occurred during Filament table/action/search rendering.
2. Model authority scopes were fast (milliseconds), so they were not the main bottleneck.
3. Permission checks (Filament Shield + Spatie Permission) were expensive at scale on local setup.
4. Database-backed session/cache in local environment added overhead to Livewire/Filament request cycles.
5. Shield tenant scoping was enabled while no tenant model was configured.

## Implemented Solution

### 1) Use file-backed session/cache in local dev
Updated `.env`:

- `SESSION_DRIVER=file`
- `CACHE_STORE=file`
- `PERMISSION_CACHE_STORE=file`

### 2) Make permission cache store configurable
Updated `config/permission.php`:

- Changed cache store to:
  - `'store' => env('PERMISSION_CACHE_STORE', 'default')`

This allows tuning permission cache independently by environment.

### 3) Disable unnecessary tenant scope in Shield
Updated `config/filament-shield.php`:

- `'is_scoped_to_tenant' => false`

This avoids extra tenant-aware overhead when tenancy is not configured.

### 4) Harden authority scopes for safety/performance consistency
Updated:

- `app/Models/LAReport.php`
- `app/Models/LAProjectsStat.php`

Both scopes now safely handle non-auth/CLI contexts using guarded auth access.

## Cache Refresh Commands
After config changes, run:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:clear
php artisan view:clear
```

## Validation Snapshot
- Scope queries (`byAuthority()->count()`) remained fast (~0.007s to 0.009s each).
- Permission benchmark improved from approximately **5.41s** to **4.48s** for the same 4,920 checks (~17% improvement).

## If Timeout Still Happens
Use this checklist:

1. Confirm `.env` has file drivers for local (`SESSION_DRIVER`, `CACHE_STORE`, `PERMISSION_CACHE_STORE`).
2. Ensure config cache is rebuilt after edits.
3. Clear stale views (`php artisan view:clear`).
4. Verify there are no long-running custom queries in Filament resources/widgets.
5. If needed, add temporary slow-query logging middleware to identify the exact route/resource crossing 30s.

## Notes
- The error location in compiled Blade files is expected and usually not the true source.
- This solution targets request overhead and authorization rendering pressure in Filament-heavy screens.
