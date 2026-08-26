# Migrating from Kaia Customer Reviews

The standalone plugin is designed to reuse all records created by the original `kaia-customer-reviews` plugin.

## Why the old internal names remain

Existing reviews are stored as the `kaia_review` post type with `_kaia_review_*` metadata. Renaming those identifiers would make the records appear missing unless every database row were migrated. The standalone plugin intentionally keeps them as a compatibility layer while using a generic repository name, installed directory, main file, plugin name, and shortcode.

## Before migration

1. Create a database backup.
2. Back up `wp-content/uploads`.
3. Record the currently active plugin version.
4. Confirm that existing reviews appear under **Customer Reviews**.
5. Keep a copy of the old plugin directory until verification is complete.

## Migration procedure

1. Download `customer-reviews-manager.zip` from the latest GitHub Release.
2. In **Plugins → Installed Plugins**, deactivate the old Customer Reviews Manager located in `kaia-customer-reviews`.
3. Do not delete the old plugin yet.
4. Install `customer-reviews-manager.zip` through **Plugins → Add New Plugin → Upload Plugin**.
5. Activate the new Customer Reviews Manager.
6. Open **Customer Reviews → All Reviews** and confirm that the existing records are present.
7. Open several reviews and verify their photos, screenshots, source links, ratings, and featured status.
8. Check the front-end review section on desktop and mobile.
9. Confirm the row and duration values under **Customer Reviews → Display Settings**.
10. Delete the old `kaia-customer-reviews` plugin only after every check passes.

Never activate both versions simultaneously. They intentionally share compatibility function names, database identifiers, and hooks; activating both can cause a fatal function-redeclaration error.

## Existing shortcode and theme integration

The old shortcode continues to render the complete Kaia section:

```text
[kaia_customer_reviews]
```

It can be replaced gradually with the cards-only shortcode after the theme or page builder provides the surrounding heading and background:

```text
[customer_reviews]
```

The legacy `kaia_home_after_story` action remains supported, so the Kaia theme does not need an immediate template change.

## Rollback

If verification fails:

1. Deactivate the standalone plugin.
2. Reactivate the old plugin.
3. Do not delete review posts or media.
4. Restore the database backup only if review data was edited during testing and must be reverted.

Because the plugins share the original storage keys, simply switching the active plugin is usually sufficient for rollback.
