# VaultNotes

Small PHP/MySQL notes app I built to practice CORS/SOP exploitation. Has two CORS misconfig vulnerabilities on purpose

## The vulns

**api/profile.php** - reflects whatever Origin header you send back in Access-Control-Allow-Origin, with credentials allowed. Any site can steal your API key

**api/notes.php** - has an origin whitelist but someone added `'null'` to it by mistake. Bypass it with a sandboxed iframe to steal notes

## Run it

```bash
docker-compose up --build
```

App runs on `localhost:8080`, attacker server on `localhost:9000`, mysql on `3306` (root/root)

## Fixes

- validate Origin against a real whitelist, don't reflect it
- don't put `null` in a whitelist
- don't mix wildcard/reflected origins with Allow-Credentials

Register, log in, then open the exploit pages from `localhost:9000` in the same browser to see it work.

## Structure
