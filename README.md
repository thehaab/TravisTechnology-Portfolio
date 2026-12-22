# Travis Technology

**Travis Church · Web development and systems administration · Seguin, Texas**

I build and maintain websites for nonprofits and small businesses. I also support the people behind them, from volunteers sending newsletters to staff tracking down a missing invoice.

[Interactive portfolio](https://travistechnology.net/resume/) · [Two-page PDF](https://travistechnology.net/resume/Travis_Technology_Portfolio.pdf) · [Design gallery](https://travistechnology.net/resume/studio.html) · [Contact Travis](mailto:travis@travistechnology.net)

[Case studies](#selected-projects) · [Logo design](#logo-design) · [Maintenance guides](operations.md) · [Code examples](examples)

**Featured work · [Front-desk billing system](#05--front-desk-billing-system)**

I designed and support the software a small business uses to prepare invoices and monthly statements. [See how I handled a missing invoice](#05--front-desk-billing-system) or [review a sample month-end checklist](operations.md#month-end-billing-support).

**Explore other projects**

- [Review a production maintenance record](#hosting-maintenance) with backup and verification steps.
- [Explore 3D terrain](#evergreen-terrain-intelligence) and a [wearable prototype](#wear-os-time-tracker).

- [Help visitors find the right event](#01--mcqueeney-lions-club) with WordPress and Google Calendar.
- [Connect local service providers](#02--connect-guadalupe) through a searchable directory.
- [Keep volunteers informed](#03--community-cycles-seguin) through a website and newsletter.
- [Connect checkout to payment processing](#04--travis-technology) with Stripe.
- [Track changes to customer records](#06--business-platform) in a Rust and PostgreSQL application.

## Live websites

Select a title or screenshot to visit the site. Desktop and mobile views captured December 21, 2026.

### [McQueeney Lions Club](https://mcqueeneylionsclub.org/)

See how the venue separates hall rentals, the booking calendar and weekly bingo.

<a href="https://mcqueeneylionsclub.org/"><img src="screenshots/mcqueeney-desktop.jpg" width="74%" alt="McQueeney Lions Club homepage on desktop"></a> <a href="https://mcqueeneylionsclub.org/"><img src="screenshots/mcqueeney-mobile.jpg" width="22.8%" alt="McQueeney Lions Club homepage on mobile"></a>

<sub>[Read the technical case study →](#01--mcqueeney-lions-club)</sub>

### [Community Cycles Seguin](https://communitycyclesseguin.org/)

Find repair services, upcoming events and volunteer roles on one nonprofit site.

<a href="https://communitycyclesseguin.org/"><img src="screenshots/community-cycles-desktop.jpg" width="74%" alt="Community Cycles Seguin homepage on desktop"></a> <a href="https://communitycyclesseguin.org/"><img src="screenshots/community-cycles-mobile.jpg" width="22.8%" alt="Community Cycles Seguin homepage on mobile"></a>

<sub>[Read the technical case study →](#03--community-cycles-seguin)</sub>

### [Charlie’s Daughter](https://charliesdaughter.restaurant/)

Browse the restaurant menu and try the mini-golf game at the bottom of the page.

<a href="https://charliesdaughter.restaurant/"><img src="screenshots/charlies-daughter-desktop.jpg" width="74%" alt="Charlie’s Daughter homepage on desktop"></a> <a href="https://charliesdaughter.restaurant/"><img src="screenshots/charlies-daughter-mobile.jpg" width="22.8%" alt="Charlie’s Daughter homepage on mobile"></a>

### [Green Spoke Cycles](https://travistechnology.net/GreenSpokeCycles/)

Compare repair services, browse available bikes and find the service request form.

<a href="https://travistechnology.net/GreenSpokeCycles/"><img src="screenshots/green-spoke-desktop.jpg" width="74%" alt="Green Spoke Cycles homepage on desktop"></a> <a href="https://travistechnology.net/GreenSpokeCycles/"><img src="screenshots/green-spoke-mobile.jpg" width="22.8%" alt="Green Spoke Cycles homepage on mobile"></a>

### [Travis Technology](https://travistechnology.net/)

Follow the path from a technology problem to service options, pricing and a help request.

<a href="https://travistechnology.net/"><img src="screenshots/travis-technology-desktop.jpg" width="74%" alt="Travis Technology homepage on desktop"></a> <a href="https://travistechnology.net/"><img src="screenshots/travis-technology-mobile.jpg" width="22.8%" alt="Travis Technology homepage on mobile"></a>

<sub>[Read the technical case study →](#04--travis-technology)</sub>

## Selected projects

### 01 · McQueeney Lions Club
**WordPress · Astra · Custom plugins · Google Calendar**

People looking for the hall sometimes found information about a visiting event instead. Even people who reached the right site needed different answers. A player wanted to know when to arrive. A renter wanted to know how many people the hall could accommodate and what it would cost.

I customized the Astra theme, built plugins for the club and reorganized navigation around those tasks. I grouped the times for doors opening, ticket sales and the first game on one bingo page, embedded a calendar and collected rental terms in one place. I also corrected public listing information that confused the venue with an event.

[See the sample WordPress shortcode](examples/hall-schedule.php) · [Review the test plan](operations.md#event-page-review)

### 02 · Connect Guadalupe
**Project leadership · Web development · Logo design · Community outreach**

I started with a practical problem for Guadalupe County service providers. Some people knew which agency to call. Others remembered a person’s name but couldn’t remember where they worked. I built a directory that let users browse by organization or search by name.

That directory grew into Connect Guadalupe, a community initiative connecting nonprofits and service providers. I designed the logo and led technical planning for a shared resource hub. The November 2024 issue of *The Seguin Spark!* introduced the project and identified me as the developer. The original contact directory remains private.

[Connect Guadalupe on Facebook](https://www.facebook.com/ConnectGuadalupe/) · [Read the announcement in The Seguin Spark! (PDF, page 3)](https://www.seguinedc.com/media/userfiles/subsite_89/files/The%20Seguin%20Spark%21%20Workforce%20Newsletter%20-%20November%202024.pdf#page=3)

### 03 · Community Cycles Seguin
**Nonprofit website · Newsletter campaigns · Volunteer coordination**

As president of Community Cycles Seguin, I manage email campaigns for the newsletter and built the public website. Visitors can look up repair services, find events and choose a volunteer role. I also introduced tools for tracking volunteers and inventory.

The [sample mailing checklist](operations.md#newsletter-and-domain-checks) covers a distinction that matters for nonprofits. A newsletter goes out to subscribers. A discussion list also needs decisions about who can reply, see addresses and read past messages.

[Current website](https://communitycyclesseguin.org/) · [Earlier version, archived source](https://github.com/thehaab/communitycycles)

### 04 · Travis Technology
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

### 05 · Front-desk billing system
**Windows IIS · PHP · SQLite · Remote support**

I built and maintain a PHP billing application on Windows IIS with separate production and staging environments. I work directly with the people who prepare estimates, print invoices and send monthly statements.

**Recovering an invoice.** A staff member converted an estimate and got an error when trying to open the invoice. I recovered the invoice within 39 minutes of the report and asked the staff member to try editing and printing it. Later that day we reviewed the printout together to see why it ran onto a second page.

**Checking the limits of a search.** Staff were looking for a particular job and had already ruled out two invoices. I searched the current database and archived records under two variations of the customer’s name. Both searches led back to the known invoices. I explained what I had checked and that I couldn’t verify another match.

**Planning for month-end.** After a statement issue one month, I contacted the front desk on the morning of the next billing deadline to let them know when I could help. That gave staff a chance to plan around my availability.

[Review a sample month-end support checklist](operations.md#month-end-billing-support)

[Try the SQLite example](examples/invoices.sql) with fictional records. It searches both names and totals payments before joining them to invoices, so a split payment does not duplicate the invoice.

### 06 · Business Platform
**Rust · PostgreSQL · Application design · In development**

I’m building a business application that lets organizations share a codebase while keeping their customer records separate. A useful test case is two organizations with customers who have the same name. A search should return only the records belonging to the organization the user is working in.

The customer module filters searches by organization and writes an audit event when a record is created or updated. I separated customer management, authorization, audit logging and branding into Rust modules so a change to one organization’s visual identity can stay separate from the rules for accessing records.

The source repository is private.

## Hosting maintenance

**Production work · December 2026 · AI-assisted administration**

A review of a hosting account with 11 sites identified deployment archives and older file copies in public directories. Some downloads were intentional. Before moving files, we checked site references and kept linked downloads and operational tools in place.

| Step | Evidence |
| --- | --- |
| Preserve | Confirmed scheduled snapshots and made separate WordPress file and database backups. |
| Archive | Moved 28 files across six sites to private storage, verified SHA-256 checksums and recorded recovery instructions. |
| Update | A plugin required a newer WordPress version. Updated core, checked database status and core integrity, then retried the plugin. Six plugins and three themes were updated overall. |
| Check | Six homepages and three additional pages returned HTTP 200. These checks established availability. Full workflow and restore tests were outside this maintenance pass. |

The [sample change record](operations.md#change-and-rollback-record) and [volunteer handoff guide](operations.md#volunteer-access-and-handoff) use fictional scenarios. Production logs and private paths stay off this page.

## Evergreen Terrain Intelligence

**ETI-3D · Geospatial software · In development**

I wanted to see how a hillside changes beneath the trees. The prototype uses a parcel identifier to locate the boundary, identify overlapping USGS elevation tiles and build an interactive bare-earth model.

![Cropped terrain view showing a valley floor and sloping banks](https://travistechnology.net/resume/terrain.webp)

In a Washington test, four LiDAR-derived tiles at 0.4572 m grid spacing covered the entire parcel. That measures coverage for one test area. It does not establish survey accuracy or nationwide availability. The wider map interface is still in development.

## Wear OS time tracker

**Experimental · Android and Wear OS**

I built task timers with elapsed-time tracking, daily totals and corrections. Voice commands depended too much on exact wording. The practical test was whether I could log an interruption without stopping to remember a command. That limitation is why I describe it as a prototype.

## Client websites

- [Charlie’s Daughter](https://charliesdaughter.restaurant/) combines a mobile menu with a mini-golf game. The menu is available independently of the game.
- [Green Spoke Cycles](https://travistechnology.net/GreenSpokeCycles/) combines repair requests, mobile photo uploads, OAuth sign-in and an administration panel.

## Logo design

| Travis Technology | Connect Guadalupe |
|:--:|:--:|
| ![Travis Technology interlocking green mark](logos/travis-technology.png) | ![Connect Guadalupe interlocking C and G wordmark](logos/connect-guadalupe.png) |
| **Fox Den Games · Horizontal** | **Fox Den Games · Stacked** |
| ![Fox Den Games horizontal logo](logos/fox-den-horizontal.png) | ![Fox Den Games stacked logo](logos/fox-den-stacked.png) |

I designed the logos for **Travis Technology**, **Connect Guadalupe** and **Fox Den Games**. For Fox Den Games, I also prepared a usage guide covering full-color, monochrome and reversed versions for different backgrounds.

## Independent demonstration

![Design mockup for a fictional community hall showing three separate event times](examples/design.svg)

*Design study for the [standalone event page](examples/events.html). The venue is fictional. The code samples were created for this portfolio with AI assistance.*

## Working with client information

I keep production repositories, customer records, mailing lists and credentials private. The [sample procedures](operations.md) illustrate how I would document changes, verify recovery and hand work to another administrator.
