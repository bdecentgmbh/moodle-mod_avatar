# Changelog

## 1.1 R3 (2026120600)

- HUD of Level Maps: with the course format Levels, the HUD of the immersive level maps shows the learner's primary
  avatar as its pilot, with the level reached; a click opens the avatar in a popup (AVA-286). Where the format draws a
  badge on the pilot, the level reached is the badge, such as 1/3, instead of dots under the name.

## 1.1 R2 (2026102001)

- Collection limits and capacities hold for concurrent requests: the checks and the collection run
  under locks (`collection::collect_if_available()`, `collection::upgrade_if_available()`).
- Galleries, the course page in inline mode, *Manage avatars* and the usage report load images,
  restrictions and counts with a fixed number of queries instead of some per avatar.
- Automatic assignment runs after the transaction of the user change has committed.

## 1.1 (2026102000)

First public release; supports Moodle 4.5 to 5.3.

- The free plugin now contains the core of the former pro edition, including its fixes: completion
  by course module, file items of the activity texts, cleanup when avatars are deleted.
- Addons extend the activity through hooks (`classes/hook`); the paid features are separate addons.
- Security: the web services act for the current user only and accept only avatars the activity
  offers; *My avatars* shows the own collection only and changes it with POST and sesskey; file,
  fragment and table access checks; escaped avatar names everywhere; restore creates avatars only
  for users who may manage the library.
- Managers can use the avatar library pages, which were limited to site administrators.
- Privacy provider for collections and avatar authors, with user lists.
- Backups contain only the avatars of the activity.
- Documentation for the Documentation Center (`docs/`).
