# Final review

## Fixed
- src/Tasks/EmailReminderDailyMailOut.php: BuildTask migrated to SS6 API (`execute(InputInterface, PolyOutput): int`, `$commandName`, static `$description`, typed `$title`).
- docs/en/INDEX.md: task URL updated to the new command name.

## ⚠️ Upgrade work still to do
- src/Tasks/EmailReminderDailyMailOut.php: `daily_limit` is read from the task class but defined on EmailReminderMailOut (pre-existing; limit is effectively null).
- src/Tasks/EmailReminderDailyMailOut.php: still uses `DB::alteration_message` for output; consider PolyOutput.
