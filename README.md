# AEA Connect Hub

The website for the Aerospace Employees Association (AEA). It gives employees one place to find AEA clubs, upcoming events, association documents, and photos from club activities.

## Pages

- **Home**: welcome message, event calendar, and officers and directors
- **Clubs**: a searchable directory with a location filter; select a club to see its officers and email about joining
- **Documents**: bylaws, forms, meeting minutes, and guides
- **Photos**: gallery of club activities

Built with [TanStack Start](https://tanstack.com/start), React, Tailwind CSS, and shadcn/ui.

## Local development

### Prerequisites

- [Node.js](https://nodejs.org/) 22 (the version CI uses)
- npm (included with Node.js)

### Setup

```bash
npm install
npm run dev
```

Then open <http://localhost:8080>. If that port is busy, Vite picks the next free port and prints the URL in the terminal.

Prefer Bun? `bun install` uses the committed `bun.lock`.

### Scripts

| Command           | What it does                            |
| ----------------- | --------------------------------------- |
| `npm run dev`     | Start the dev server with hot reload    |
| `npm run build`   | Create a production build in `.output/` |
| `npm run preview` | Serve the production build locally      |

To lint or format the app code, run `npx eslint src` or `npx prettier --write src`.

### Where content lives

Most of the site's content is in [`src/data/aea.ts`](src/data/aea.ts): events, clubs, officers and directors, documents, and photos. Edit that file to change what the site shows. Pages and components are in `src/routes/` and `src/components/`.

Each club has a name, location (`site`), one-line summary, description, and officers. The location filter lists whatever locations the clubs use, so spell each one the same way every time. The site and this repository are public, so leave out email addresses and building or room names.

## Open items

Design changes are sketched and approved before they are built.

### Current work

- [x] Choose a visual direction: a directory list, with club details in a pop-up card
- [x] Build the approved clubs directory
- [ ] Design and publish an under-construction page
- [ ] Hide the officers and directors section until real names are available
- [x] Replace the placeholder clubs with real club profiles, including the current Aerospace Players board
- [x] Slim down the footer
- [x] Move the club location filter behind a filter button
- [ ] Redesign the home, documents, and photos pages

### Content still needed

- [ ] AEA officers and directors
- [ ] Real photos, documents, and upcoming events (the calendar has none after November 2026)
- [ ] How each club wants to be contacted, and when it meets
- [ ] Site names as they should appear (ATC, Chantilly, Colorado Springs)

### Confirm with clubs

- [ ] Whether the two softball entries are separate clubs
- [ ] Current officers for the Scuba Club
- [ ] Current status of the Hockey Club
- [ ] Photo and Video, and The Rackets Club: left off the site for now

### Ideas for later

- Individual club pages with links
- A place for club constitutions
- An easier way for clubs to update their listing
- A newsletter or photo roundup

### Maintenance

- [ ] Complete a security and privacy review of legacy content (details are kept out of this public file)
- [ ] Decide what to do about old club website addresses, which no longer load
- [ ] Exclude legacy content from `npm run lint` and `npm run format`
- [ ] Resolve legacy file names that differ only by capitalization
- [ ] Decide whether to keep `package-lock.json` (CI installs with `bun.lock`)
- [ ] Match `CNAME` to the GitHub Pages domain and turn on HTTPS enforcement
- [ ] Delete merged branches
