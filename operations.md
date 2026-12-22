# Sample maintenance and handoff guides

These are example procedures for a small organization. Adapt them to the hosting provider and agree on the change window, decision maker and acceptable downtime before starting.

## WordPress maintenance

- [ ] Record the site owner, maintenance window and current WordPress, PHP, theme and plugin versions. Confirm the organization controls account recovery and that each administrator uses an individual account with MFA.
- [ ] Identify the tasks that must keep working. For a hall, check the calendar, booking inquiry and mobile navigation before making changes.
- [ ] Capture a matching database and file backup. Confirm a recent restore test succeeded before proceeding.
- [ ] Apply updates on staging in small groups. Repeat the task checks while signed out and review application errors. Stop for broken forms, missing content or new errors.
- [ ] With approval, repeat the tested changes in production. Clear relevant caches, repeat the checks and confirm receipt of a test inquiry with the designated recipient.
- [ ] Record versions, results, outstanding issues and the next owner. If a critical task fails, stop deployment and follow the agreed recovery plan.

## Backup and recovery drill

1. Agree on the maximum data loss and downtime the organization can tolerate. Record the backup timestamp, storage location reference and restore start time.
2. Restore the database, uploads, themes, plugins and required configuration into an isolated environment. Disable outbound email, payment actions and scheduled jobs before starting the restored application.
3. Verify a recent post, an older image, a known test account and a representative form. Check that the test environment has no production callbacks.
4. Compare the actual restore duration and recovered data timestamp to the agreed targets. Record gaps and assign a retest date.
5. Remove the temporary copy according to retention policy. A production rollback requires separate approval and a plan to preserve orders or submissions received since the backup.

## Newsletter and domain checks

- [ ] Confirm the audience and sender. A newsletter is one-way communication. For a discussion list, also define who may post, see addresses, moderate and read archives.
- [ ] Record existing DNS values and TTLs in the organization’s change log. Inventory authorized senders before changing SPF. Confirm the provider’s DKIM selector and DMARC reporting destination.
- [ ] Send to test accounts at two providers. Inspect received message headers for SPF, DKIM and DMARC results and alignment with the visible From domain. Investigate failures before expanding delivery.
- [ ] Check links, reply routing, recipient privacy, unsubscribe behavior and suppression of removed addresses. For discussion lists, test replies and archive access with a nonmember account.
- [ ] Pilot with a small group. Pause on unexpected address disclosure or delivery failures. Restore previous settings if needed and recheck after DNS caches expire. Share aggregate results without subscriber addresses.

## Event page review

Open [events.html](examples/events.html) locally. At phone and desktop widths, check that each time stays with its label. Use Tab and Enter to open both questions without a mouse.

The [shortcode plugin](examples/hall-schedule.php) is an independent WordPress example. It uses the active theme for styling. It has not been tested in WordPress. On a disposable staging site, place the file in its own folder under `wp-content/plugins`, activate Hall Schedule Example and insert a Shortcode block.

| Input | Expected result |
| --- | --- |
| `[tt_hall]` | Thursday with doors at 5:30 PM, sales at 6 PM and play at 7:30 PM |
| `[tt_hall day="Friday" start="20:00"]` | Friday with play at 8 PM |
| `[tt_hall sales="25:00"]` | Schedule unavailable message |
| `[tt_hall start="17:00"]` | Schedule unavailable because play precedes sales |

The example assumes a same-day event in venue local time. Deactivate and remove the plugin after testing.

## Example handoff

> The calendar update passed on desktop. The mobile menu still hides the booking link, so I held the release. The current public site is unchanged. I’ll retest the menu with the site coordinator before scheduling another release.

## Month-end billing support

Sample checklist for a small office. Keep customer details in the approved private system.

- [ ] Before statements go out, ask who is running billing, when they need to finish and which issues could delay them. Share support availability and a backup contact if one is available.
- [ ] Log each request with an owner, the affected task, a private record reference and the next update time. Set a reminder. Send an update even if the investigation is still open.
- [ ] For a missing invoice, check draft and converted records first. Search current and archived records under alternate names. Distinguish duplicate backup copies from distinct transactions.
- [ ] Before changing data, preserve the original and confirm permission. Test the proposed correction in staging. For a mailed statement, retain the issued version and document the approved adjustment.
- [ ] Ask the person who reported the problem to repeat the affected task. Record what they verified and what remains open. If a lookup yields no match, describe the search scope and ask for another identifying detail.

**Sample handoff with fictional details**

> The invoice opens again. Alex will check print preview before the 3 p.m. statement run. I’ll check back at 2 p.m. and keep the request open until Alex confirms the totals and page layout.

## Volunteer access and handoff

Sample procedure for a rotating committee position.

1. Ask the committee lead to confirm the incoming and outgoing volunteers, the effective date and which lists, calendars and folders the role needs.
2. Inventory ownership before removing access. Transfer files, recurring meetings and recovery responsibilities to organization-controlled accounts.
3. Grant the incoming volunteer individual access with only the permissions needed. Set up multifactor authentication and document who can help recover access.
4. With test accounts, check what an ordinary member can see in the directory, message headers, replies and archives. Check that a former member cannot read restricted content.
5. Revoke the outgoing volunteer’s role, forwarding rules, active sessions and shared links where appropriate. Review any shared credentials and rotate them if needed.
6. Record sign-off and unresolved work in the private change log. Keep names, addresses and membership lists out of public documentation.

## Change and rollback record

| Field | Example for a fictional organization |
| --- | --- |
| Change | Update a calendar plugin before the next registration period |
| Owner | Site administrator, with the events coordinator testing |
| Before | Save database and site files, verify the restore point and capture the event page on mobile |
| Stop condition | A published event disappears or a test registration fails |
| Recovery | Pause registrations, preserve new submissions, restore the prior plugin and compatible data in staging, verify, then apply the approved recovery to production |
| Close | Confirm the next event, registration receipt and mobile view with the coordinator. Record any remaining issue and the next update time. |
