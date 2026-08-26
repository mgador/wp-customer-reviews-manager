# Releases and updates

The repository distributes updates through public GitHub Releases. WordPress websites do not update from every commit pushed to `main`.

## Release contents

Every release must include an asset named exactly:

```text
customer-reviews-manager.zip
```

The ZIP must have this root structure:

```text
customer-reviews-manager/
├── customer-reviews-manager.php
├── assets/
├── includes/
├── templates/
├── readme.txt
└── LICENSE
```

The updater deliberately ignores releases without that asset. This prevents WordPress from installing GitHub source archives whose generated root directory changes with each version.

## Prepare a release

1. Choose the new semantic version, such as `1.2.1`.
2. Update the `Version` plugin header in `customer-reviews-manager.php`.
3. Update the `CRM_VERSION` constant in the same file.
4. Update `Stable tag` in `readme.txt`.
5. Add release notes to `CHANGELOG.md` and `readme.txt`.
6. Run PHP syntax checks.
7. Build and inspect the local ZIP.
8. Commit and push the changes to `main`.
9. Create and push a matching tag prefixed with `v`.

Example:

```powershell
git tag v1.2.1
git push origin main
git push origin v1.2.1
```

The GitHub Actions workflow checks that the plugin header, stable tag, and Git tag contain the same version. It then creates the stable ZIP and publishes or updates the GitHub Release.

## Build locally

From the repository root, run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/build.ps1
```

Inspect the generated archive at `build/customer-reviews-manager.zip` before tagging.

## How WordPress detects an update

The plugin header declares the repository as its Update URI. WordPress invokes the plugin’s GitHub update handler, which checks the latest public release through the GitHub API and caches the response for six hours.

An update appears only when:

- The release is published, not a draft or prerelease.
- Its tag is a valid version and is newer than the installed version.
- The release contains `customer-reviews-manager.zip`.
- The website can reach `api.github.com` and GitHub’s release-download host.

Site administrators can enable or disable automatic updates from **Plugins → Installed Plugins**.

## Version-control policy

- Use `main` for releasable source.
- Do not tag unfinished work.
- Do not modify a published tag to deliver different source.
- Create a new patch version for every correction.
- Keep the release ZIP out of Git; the workflow and local build script generate it.
