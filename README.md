# SQLi Vulnerable Lab

A small PHP/MySQL lab I built to practice SQL injection from the ground up — three challenges, each with a different filtering approach, going from a completely open injection point to a proper blind scenario.

The idea was to isolate one variable at a time: same functionality (a product search by ID), same database, but the way user input gets handled changes from level to level. That way the focus stays on understanding *why* a specific bypass works instead of guessing payloads.

## Setup

Everything runs in Docker, no local PHP/MySQL setup needed.

```bash
docker-compose up --build
```

Then open `http://localhost:8080`. The database container needs a few seconds to initialize on first run — if you get a connection error on the first load, just refresh after a moment.

## The challenges

**Level 1** — no filtering at all. User input goes straight into the query, and MySQL errors are printed as-is. This is the classic starting point: use the error output to figure out the query structure, then move into a UNION-based extraction.

**Level 2** — quotes get escaped, but the input is used in a numeric context (no quotes around it in the query), and error messages are hidden. Escaping quotes doesn't do much when the injection point never needed quotes in the first place.

**Level 3** — no visible errors and no distinguishable failure states. Every "wrong" outcome (a broken query or a query that just returns nothing) shows the exact same message. The only signal you get is whether a product shows up or not. This one has to be solved blind.

Each level has a `flag` table sitting next to the normal `products` table — that's the target.

## Stack

- PHP 8.2 + Apache
- MariaDB 10.11
- Docker Compose for orchestration
