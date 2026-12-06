# Upgrading silverstripe-linkable to Silverstripe CMS 6

## New requirements

⚠️ **BREAKING CHANGE:** Update `composer.json` constraints. Silverstripe 4 and 5 are no longer supported.

| Package | Old | New |
|---|---|---|
| `silverstripe/framework` | `^4.0 \|\| ^5.0` | `^6.0` |
| `silverstripe/vendor-plugin` | `^1.0 \|\| ^2.0` | `^3.0` |
| `unclecheese/display-logic` | `*` | `^4.0` |
| `embed/embed` | `^4.0` | `^4.0` (unchanged) |

- The `phpunit/phpunit` `require-dev` entry has been removed. Install PHPUnit via your project (or `silverstripe/framework` dev requirements) if you run this module's tests.

## 🚨 Items requiring manual review

**🚨 CRITICAL REVIEW REQUIRED: `embed/embed ^4` API usage in `EmbeddedObject` is unverified.** `getOEmbed()` and `$info->code` are used, and the legacy `use Embed\Adapters\Adapter;` import is still present. v4 no longer has the v3 `Adapter` API. Test embedding of video, rich, photo and link URLs end to end before release.

**🚨 CRITICAL REVIEW REQUIRED: `_config/linkable.yml` extends `Page` in the global namespace.** Confirm that class exists in your project. If you use `App\Pages\Page` or similar, update the config.

**🚨 CRITICAL REVIEW REQUIRED: `EmbeddedObjectField::saveInto()` now uses `getFormattedValue()` in place of `Value()`.** The code still reads `$val['sourceurl']` as an array. Confirm `getFormattedValue()` returns the array structure in SS6. If it returns a string, saving embeds will silently fail.

**🚨 CRITICAL REVIEW REQUIRED: `Convert` import in `EmbeddedObjectField.php`.** The diff adds `Convert::raw2att()` but no `use SilverStripe\Core\Convert;` statement. Check the file imports it. If not, the thumbnail render will fatal.

## API changes

### Return types

⚠️ **BREAKING CHANGE:** Subclasses that override these methods must add matching return types:

- `Link::forTemplate(): string`
- `Link::validate(): ValidationResult`
- `EmbeddedObject::forTemplate(): string`

**🚨 `Link::forTemplate()` builds its result from `renderWith()`, which returns `DBHTMLText`. This only works because of PHP weak-mode `__toString` coercion. Add `strict_types` to your own overrides with care.** If you rely on the `DBHTMLText` object (for example, chaining methods in templates), cast explicitly.

### Form fields

- Replace `FormField::Value()` with `getFormattedValue()` (or `getValue()`). `Value()` is removed. This affects `LinkField` and `EmbeddedObjectField`. Update custom subclasses or extensions that call `Value()` on these fields.
- Replace `$this->owner->extend('updateLinkForm', $form)` with `$this->extend(...)` in `LinkField`. A `FormField` has no `owner`. The old call would error on SS6. Extensions hooking `updateLinkForm` are unaffected.

## Templates

- In `EmbeddedObjectField.ss`, replace the legacy `<% _t('Linkable.INSPECT','Inspect') %>` with `<%t Linkable.INSPECT 'Inspect' %>`. If you override this template, make the same change.

## Security fixes

- `EmbeddedObject::forTemplate()` now escapes `ExtraClass`, `SourceURL`, `Title`, `Width` and `Height`. Output of `link` and `photo` types changes from raw to escaped values. Check any templates or CSS that depended on unescaped HTML in these fields.
- `EmbeddedObjectField` now escapes `ThumbURL` in the thumbnail `<img>`.

**🚨 Unresolved security issues (not fixed by this upgrade):**

- **`LinkField::LinkForm`, `doSaveLink` and `doRemoveLink` have no explicit permission checks.** They rely on the parent form or controller. `LinkID` is loaded without `canView()` or `canEdit()` checks. Add these checks.
- **`EmbedHTML` is output raw by design, and `Embed` fetches user-supplied URLs (SSRF potential).** Restrict embed editing to trusted users.
- **`Link` URL validation uses `FILTER_VALIDATE_URL`, which allows schemes such as `javascript:`.** Add a scheme allow-list (`http`, `https`, `mailto`, `tel`).

## Upgrade checklist

1. Update `composer.json` and run `composer update`.
2. Add return types to any `Link` or `EmbeddedObject` subclass overrides.
3. Replace `->Value()` calls on `LinkField` and `EmbeddedObjectField`.
4. Update overridden `EmbeddedObjectField.ss` templates to `<%t %>` syntax.
5. Run `dev/build?flush`.
6. Complete the 🚨 review items above.
