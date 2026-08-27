XSS-Lab

Vulnerable PHP app with 3 XSS challenges, each with a different filter to bypass.

Levels

Level 1 - Non-recursive filter bypass Blacklist strips <script, event handlers, javascript: etc. but only in one pass, so nesting the payload inside itself gets it to reassemble after filtering. Reflected XSS, stored in session.

Level 2 - Attribute injection Input gets reflected inside value='...'. Filter encodes <, >, " but not the single quote used to close the attribute, so you can break out and add a new event handler.

Level 3 - DOM XSS, incomplete blacklist Search feature takes ?q= and renders it with innerHTML after running it through a JS sanitizer. Sanitizer blocks a long list of tags/events but not all of them - find the gap (Burp Intruder helps).

Stack

PHP 8.2 + Apache, vanilla JS for level 3, Docker.

Run it
bash
docker compose up --build -d

Then open http://localhost:8080

Note

Intentionally vulnerable, for learning only. Don't deploy this publicly.