---
title: Upgrading PiranhaGrid
description: Upgrade to the latest version of PiranhaGrid.
---

# Upgrade PiranhaGrid

## Upgrading

Upgrading to the latest version of PiranhaGrid is generally as simple as
running:

```bash
composer update piranha-software/livewire-grid
```

PiranhaGrid follows semantic versioning, so breaking changes are easily
discernible from the version number.

You can also check the
[CHANGELOG.md](https://github.com/PiranhaSoftware/livewire-grid/blob/master/CHANGELOG.md)
for detailed descriptions of breaking changes and new features.

### Published Themes

Special care is taken to ensure that the bundled themes remain backwards
compatible between non-breaking releases.

If you have published the bundled themes, we highly recommend updating them to
remain in step with the latest bundled versions. Otherwise, you may miss
important bugfixes and improvements.

Keeping up-to-date with theme changes also makes it easier to upgrade in the
event of breaking theme changes in the future.
