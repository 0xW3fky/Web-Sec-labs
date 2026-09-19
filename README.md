# SSTI Lab

Deliberately vulnerable web application demonstrating Server-Side Template Injection (SSTI) using PHP and Twig, with three levels of increasing difficulty.

## Stack
- PHP 8.2 (Apache)
- Twig 3.x
- Docker / Docker Compose

## Running

```bash
docker compose up --build -d
```

Open `http://localhost:8080`

## Levels

### Level 1 — No Filtering
User input is passed directly into `Twig::createTemplate()`, treating it as template source instead of data.

**Payload:**
```
{{7*7}}
```

**Fix hint:** Never pass user input into `createTemplate()`. Pass it as a variable to a fixed template instead: `$twig->render('template', ['name' => $name])`.

### Level 2 — Blacklist Filtering
A blacklist using `str_ireplace()` blocks dangerous keywords like `system`, `exec`, `_self`. Since replacement isn't recursive, wrapping the blocked word inside itself survives the filter (e.g. `syssystemtem` → `system` after one pass).

**Payload:**
```
{{['id']|filter('syssystemtem')}}
```

**Fix hint:** Blacklists are inherently bypassable. Use Twig's Sandbox extension with an explicit whitelist instead of trying to blocklist dangerous strings.

### Level 3 — Misconfigured Sandbox
Twig's Sandbox is enabled, but a dangerous function was mistakenly added to the allowed functions list.

**Payload:**
```
{{ shell_exec('id') }}
```

**Fix hint:** Review every function/filter added to a sandbox whitelist — only allow what's strictly necessary, and never register raw system-level PHP functions as Twig functions.

## Disclaimer
Built for educational purposes only — to practice identifying and exploiting SSTI vulnerabilities in a controlled environment.
