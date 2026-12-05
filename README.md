# Silverstripe email reminder module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-email_reminder.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-email_reminder)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-email_reminder/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-email_reminder/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-email_reminder/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-email_reminder?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/email_reminder/version)](https://packagist.org/packages/sunnysideup/email_reminder)
[![License](https://poser.pugx.org/sunnysideup/email_reminder/license)](https://packagist.org/packages/sunnysideup/email_reminder)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/email_reminder/d/monthly)](https://packagist.org/packages/sunnysideup/email_reminder)


## TL;DR

This module sends out reminders for Members (users) to renew their membership (or similar).

You can create zero to many reminders that go out to each member as customised emails.

This is done by running a daily task that checks which users are about to expire and emails them a reminder.  

You can set up as many reminders as you like - e.g. 10 days before, 5 days before, etc...

### Daily task

 A daily task can run through all the users to check who needs a membership.
 You will need to set this up using a cron job or similar.

### Screenshot Examples

Here are four screenshots that give you a flavour for what the module does.

##### Modeladmin:
![Example 1](https://raw.githubusercontent.com/sunnysideup/silverstripe-email_reminder/master/docs/en/examples/Example1.png)

##### Main Details:
![Example 2](https://raw.githubusercontent.com/sunnysideup/silverstripe-email_reminder/master/docs/en/examples/Example2.png)

##### Email Content:
![Example 3](https://raw.githubusercontent.com/sunnysideup/silverstripe-email_reminder/master/docs/en/examples/Example3.png)

##### Sent Emails:
![Example 5](https://raw.githubusercontent.com/sunnysideup/silverstripe-email_reminder/master/docs/en/examples/Example5.png)

##### What is happening today?
![Example 4](https://raw.githubusercontent.com/sunnysideup/silverstripe-email_reminder/master/docs/en/examples/Example4.png)


### Email Formatting

We use the emogrifier class to make sure the email looks as it was designed.
Emogrifier places CSS inline from a CSS file.  This CSS file can be set in the configs.

At the same time, we also replace a bunch of common links in the email content:
 * `[PASSWORD_REMINDER_LINK]`
 * `[LOGIN_LINK]`
 * `[DAYS_TO_EXPIRATION]`: for days past expiration it wil return the absolute integer (e.g. expired ten days ago should be -10 but is shown shown as 10).  

You can also set up zero to many custom replacers e.g.
 * `[RENEW_MEMBERSHIP_LINK]` using a custom class.


The replacement is shown with the HTML editor of the message, so that the editor knows how to use it and what to expect.

If you add `[PASSWORD_REMINDER_LINK]` to your message then this becomes: <u>`password reset`</u> (linking to the page where you can reset password)
Behind the scenes we replace the placeholder with a link link this: `<a href="Security/lostpassword">password reset</a>`.  The `password reset` phrase can be edited in the `lang*` file`

The HTML of the email can also be set in the custom template file for the email.


#### Slow Down and Security

The system will only ever send `n` mails per day (see configs).  This is to ensure that we don't accidentally spam all our users due to some sort of bug / glitch.  In the CMS, you can view the  `EmailReminder_EmailRecord` records to make sure emails are being sent correctly. These can be found under the `Security` tab in the CMS, as well as being shown with each `member`.


#### Inspiration / Ideas

 * https://github.com/silverstripe-labs/silverstripe-newsletter: how to set up email templates and how to allow the selection of available templates in the CMS.
 * https://github.com/sunnysideup/silverstripe-newsletter_emogrify: how to emogrify.
 * https://github.com/unclecheese/silverstripe-permamail: seems great - might be used in conjunction with this module?


#### Setting up a Cron job

The task to run is `dev/tasks/email-reminder-daily-mail-out`. A few things to remember:
 * theme-ing may not work / work differently from command line
 * In the `EmailReminder_NotificationSchedule` you can set up test emails.
 * Not sure how to set up a cron job? Google it.

### Outstanding issues (Silverstripe 6 review)

- src/Tasks/EmailReminderDailyMailOut.php: still uses `DB::alteration_message` instead of PolyOutput (minor).
- src/Model/EmailReminderNotificationSchedule.php: `DateField`/`DataObject` values are interpolated into SQL; they are only validated against dropdown options, and only CMS users with the permission can set them (minor).
- composer.json: `sunnysideup/cms-edit-link-field` was used but not required; added as `dev-main`, confirm it is SS6 compatible (minor).


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/email_reminder
```

### Configuration



In the `_config` folder you will find the `email_reminder.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `email_reminder.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
