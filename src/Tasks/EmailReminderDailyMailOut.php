<?php

namespace SunnySideUp\EmailReminder\Tasks;

use Symfony\Component\Console\Command\Command;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\ORM\DB;
use SunnySideUp\EmailReminder\Api\EmailReminderMailOut;
use SunnySideUp\EmailReminder\Model\EmailReminderNotificationSchedule;

class EmailReminderDailyMailOut extends BuildTask
{
    protected $verbose = true;

    protected $testOnly = false;

    private static string $commandName = 'email-reminder-daily-mail-out';

    protected string $title = 'Email Reminder Daily Mail Out';

    protected static string $description = 'Send out daily email reminders';


    public function setVerbose($b)
    {
        $this->verbose = $b;
    }

    public function setTestOnly($b)
    {
        $this->testOnly = $b;
    }

    /**
     * @todo: https://docs.silverstripe.org/en/3.1/developer_guides/extending/injector/ implement
     * for email class to be used...
     *
     * expire date = 08-09
     * days before 7
     * min: current date + 7 - grace days
     * min: current date + 7
     *
     * expire date = 08-09
     * days after 7
     * min: current date - 7
     * max current date - 7 - grace days
     */
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $this->runAll();

        return Command::SUCCESS;
    }

    protected function runAll()
    {
        $reminders = EmailReminderNotificationSchedule::get();
        foreach ($reminders as $reminder) {
            if ($this->verbose) {
                DB::alteration_message('Sending reminder for ' . $reminder->Title, 'created');
            }
            if (! $reminder->hasValidFields()) {
                if ($this->verbose) {
                    DB::alteration_message('... Skip, does not have valid fields ' . $reminder->Title, 'deleted');
                }
                continue; // skip if task is not valid
            }

            if ($reminder->IsImmediate()) {
                if ($this->verbose) {
                    DB::alteration_message('... Is immediate send, no need to send', 'edited');
                }
                continue; // skip if they are sent on the fly...
            }

            if ($reminder->Disable) {
                if ($this->verbose) {
                    DB::alteration_message('... Is disabled for daily, no need to send', 'edited');
                }
                continue; // skip if task is disable
            }

            // Use StartsWith to match Date and DateTime fields
            if ($this->testOnly) {
                if ($this->verbose) {
                    DB::alteration_message('... Sending test email', 'edited');
                }
                if ($reminder->SendTestTo) {
                    $emails = explode(',', $reminder->SendTestTo);
                    foreach ($emails as $email) {
                        $reminder->sendOne($email, $isTestOnly = true);
                    }
                }
            } else {
                $limit = Config::inst()->get(EmailReminderMailOut::class, 'daily_limit');
                $records = $reminder->CurrentRecords()->limit($limit);
                if ($this->verbose) {
                    DB::alteration_message('... Sending our real emails' . $records->count(), 'edited');
                }
                if ($records) {
                    foreach ($records as $record) {
                        $reminder->sendOne($record, $isTestOnly = false);
                    }
                }
            }
        }
    }
}
