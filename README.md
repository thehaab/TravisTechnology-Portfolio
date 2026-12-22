# Travis Technology

**Travis Church · Web development and systems administration · Seguin, Texas**

I help small businesses and nonprofits maintain the systems they use every day. These five projects range from helping a visitor find the right event time to helping a staff member recover an invoice after a migration.

[Selected projects](#selected-projects) · [Maintenance guides](operations.md) · [Code samples](examples) · [Business website](https://travistechnology.net)

![Design mockup for a fictional community hall showing three separate event times](examples/design.svg)

*Design study for the [standalone event page](examples/events.html). The venue is fictional. The code samples were created for this portfolio with AI assistance.*

## Selected projects

### 01 · McQueeney Lions Club
**WordPress · Astra · Custom plugins · Google Calendar**

People looking for the hall sometimes found information about a visiting event instead. Even people who reached the right site needed different answers. A player wanted to know when to arrive. A renter wanted to know how many people the hall could accommodate and what it would cost.

I customized the Astra theme, built plugins for the club and reorganized navigation around those tasks. I grouped doors, sales and play times on one bingo page, embedded a calendar and collected rental terms in one place. I also corrected public listing information that confused the venue with an event.

[See the sample WordPress shortcode](examples/hall-schedule.php) · [Review the test plan](operations.md#event-page-review)

### 02 · Community Cycles Seguin
**Nonprofit website · Newsletter campaigns · Volunteer coordination**

I built the website and manage the newsletter for a volunteer-run bicycle nonprofit. The public site gives visitors a place to find events and support the organization. The newsletter lets us take updates directly to subscribers. Behind the scenes, I introduced volunteer and inventory tracking tools.

For a schedule change, I would update the website first, then link to that page from the newsletter. If a date changes again, volunteers have one public page to correct.

[Archived website source](https://github.com/thehaab/communitycycles) · [Sample mailing checklist](operations.md#newsletter-and-domain-checks)

### 03 · Travis Technology
**Stripe · E-commerce · Workflow automation**

I connected my business website to Stripe and automated the payment workflow. One question I use when reviewing a checkout is what happens if a customer pays and closes the browser before the confirmation page loads.

The diagram below shows a **reference design** for that case. It separates the customer’s return page from the process that records a payment. It omits private implementation details.

```mermaid
flowchart TD
  A[Checkout] --> B[Stripe]
  B --> C[Customer return page]
  B --> D[Verify payment notification]
  D --> E{Already processed?}
  E -->|Yes| F[Acknowledge duplicate]
  E -->|No| G[Record payment and queue follow-up]
```

[Separate public storefront project](https://github.com/thehaab/eCommerceAppFE) · [Companion Express API](https://github.com/thehaab/eCommerceAppBE)

### 04 · Front-desk billing system
**Windows IIS · PHP · SQLite · Remote support**

After a migration, staff needed to find older invoices. I compared imported customer, invoice, payment and line-item records. Two spellings of the same customer name explained why a single search missed relevant transactions.

I traced the paid invoices back to their records and gave staff the information they needed without asking them to interpret database output. I also checked HTTPS access to the PHP login page in an environment with separate staging and production applications.

[Try the SQLite example](examples/invoices.sql) with fictional records. It searches both names and totals payments before joining them to invoices, so a split payment does not duplicate the invoice.

### 05 · Guadalupe County Interagency Directory
**JavaScript · HTML · Community resources**

Some visitors know the agency they need. Others remember only a person’s name. I built a directory that supports both approaches. It groups contacts under alphabetized organizations and filters names without regard to capitalization.

The directory runs in the browser. That keeps hosting simple and makes it suitable only for information approved for public distribution.

[Browse the directory implementation](https://github.com/thehaab/GuadalupeInteragency/blob/main/script.js)

## Working with client information

I keep production repositories, customer records, mailing lists and credentials private. The [sample procedures](operations.md) illustrate how I would document changes, verify recovery and hand work to another administrator.
