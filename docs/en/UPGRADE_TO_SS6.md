# Upgrade to Silverstripe CMS 6

## Requirements

⚠️ BREAKING CHANGE: Silverstripe CMS 4 and 5 are no longer supported.

- `silverstripe/cms` is now `^6.0` (was `^4 || ^5`).
- `sunnysideup/sanitise-class-name` and `sunnysideup/yes-no-any-filter` are now `dev-main` (were `5.x-dev`).

**🚨 CRITICAL REVIEW REQUIRED / RISKY: Both `sunnysideup/*` dependencies point to `dev-main`, an unstable branch. Tag stable SS6-compatible releases and pin to them before production use. Your project must allow `dev` stability (`minimum-stability: dev` or explicit `@dev` constraints), or `composer update` will fail.**

## Scheduled task (BuildTask)

⚠️ BREAKING CHANGE: `EmailReminderDailyMailOut` now uses the SS6 `BuildTask` API.

- Replace `run(HTTPRequest $request)` with `execute(InputInterface $input, PolyOutput $output): int`. It is `protected` and returns `0` on success.
- Replace `private static $segment` with `private static string $commandName`. The value is unchanged: `email-reminder-daily-mail-out`.
- `$title` is now typed (`protected string`).
- `$description` is now `protected static string`.
- If you subclass this task or override any of these properties or methods, update them to match these signatures.

⚠️ BREAKING CHANGE: Update cron jobs and anything else that calls the task.

- Old URL: `dev/tasks/EmailReminder_DailyMailOut`
- New URL: `dev/tasks/email-reminder-daily-mail-out`
- In SS6 you can also run the task from the CLI: `vendor/bin/sake tasks:email-reminder-daily-mail-out`.

**🚨 CRITICAL REVIEW REQUIRED / RISKY: Verify your cron job calls the new task name after deploying. The old name no longer resolves, so a stale cron job fails silently and no reminders are sent.**

## ViewableData replaced by ModelData

⚠️ BREAKING CHANGE: The following classes now extend `SilverStripe\Model\ModelData` instead of `SilverStripe\View\ViewableData`:

- `SunnySideUp\EmailReminder\Api\EmailReminderEmogrifier`
- `SunnySideUp\EmailReminder\Api\EmailReminderMailOut`
- `SunnySideUp\EmailReminder\Api\EmailReminderReplacerClassBase`

Action for your project:

- Replace `use SilverStripe\View\ViewableData;` with `use SilverStripe\Model\ModelData;` in any subclass of these classes, such as custom replacer classes.
- Replace `use SilverStripe\View\ArrayData;` with `use SilverStripe\Model\Data\ArrayData;`.
- Check that any custom template-facing methods or casting on subclasses still work under `ModelData`.

## Open items

**🚨 CRITICAL REVIEW REQUIRED / RISKY: `daily_limit` is read from the task class (`EmailReminderDailyMailOut`) but is configured on `EmailReminderMailOut`. This predates the upgrade. As a result the limit is effectively `null`, so the daily send limit is NOT enforced. Fix the config or the lookup, and test it before relying on the limit to protect your mail server.**

**🚨 CRITICAL REVIEW REQUIRED / RISKY: The task still outputs through `DB::alteration_message()` instead of the `PolyOutput` it now receives. Output may be missing or badly formatted in CLI or HTTP runs. Move to `$output->writeln()` when convenient.**

## Other changes

- Docs: `docs/en/INDEX.md` now lists the new task name.
- `composer.json`: `extra` changed from `[]` to `{}` (valid JSON object).
- `.gitignore`: `.agents/` is now ignored.
