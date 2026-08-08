# BankSync — Deliberately Vulnerable Banking App (CSRF Focus)
**For educational purposes only.** This application contains intentional
security vulnerabilities. Do not deploy on a public server or use real data.

## Overview

BankSync is a simple two-user banking web app (PHP + MySQL) built to
demonstrate **three distinct CSRF vulnerability types** each on a
different feature

 Feature  Vulnerability 
| Change Email | CSRF token present, but validated without binding to the session (any previously issued token is accepted) |

| Transfer Money | SameSite=Lax bypass via a GET-based state-changing endpoint, chained with an open redirect gadget |

| Change Password | JSON-based CSRF via Content-Type confusion (`text/plain` accepted, no Content-Type validation) |

## Quick Start (Docker)

```bash
git clone https://github.com/YOUR_USERNAME/banksync.git
cd banksync
docker-compose up --build
```

Then open: **http://localhost:8080**

## Test Accounts

| Username | Password |
|---|---|
| user1 | password123 |
| user2 | password123 |

## Resetting the Database

```bash
docker-compose down -v
docker-compose up --build
