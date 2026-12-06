## Fixed
- src/Forms/LinkField.php: `$this->owner->extend()` -> `$this->extend()` (FormField has no `owner`; would error on SS6).
- src/Models/EmbeddedObject.php: escaped ExtraClass/SourceURL/Title/Width/Height in `forTemplate()` (XSS via embedded/remote data).
- src/Forms/EmbeddedObjectField.php: escaped ThumbURL in thumbnail `<img>` (XSS).

## 🚨 Security issues needing a human
- src/Forms/LinkField.php: `LinkForm`/`doSaveLink`/`doRemoveLink` have no explicit permission checks (rely on parent form/controller); `LinkID` is loaded without `canView/canEdit` checks.
- src/Forms/EmbeddedObjectField.php / src/Models/EmbeddedObject.php: `EmbedHTML` is output raw by design, and `Embed` fetches user-supplied URLs (SSRF potential) — restrict to trusted editors.
- src/Models/Link.php: URL validation via `FILTER_VALIDATE_URL` allows `javascript:` style schemes.

## ⚠️ Upgrade work still to do
- _config/linkable.yml: extends `Page` (global namespace); verify it exists in the target project.
- Verify `embed/embed ^4` API use in EmbeddedObject (`getOEmbed()`, `$info->code`) — v4 differs from the v3 `Adapter` API.
