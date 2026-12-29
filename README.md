# Web-Sec-Labs

A collection of small, intentionally vulnerable web applications for learning
about common web security flaws in a local environment. Each lab has its own
README with setup details and challenges.

## Labs

| Folder | Topics |
| --- | --- |
| [`CORS-Lab`](CORS-Lab/) | CORS and same-origin policy misconfigurations |
| [`Race-condition-lab`](Race-condition-lab/) | OTP limits, likes and points, and wallet withdrawals |
| [`SQLi-lab`](SQLi-lab/) | SQL injection, from direct input to blind challenges |
| [`SSRF-lab`](SSRF-lab/) | Server-side request forgery and progressively stricter filters |
| [`SSTI-lab`](SSTI-lab/) | Template injection, filtering, and sandbox configuration |
| [`XSS-Lab`](XSS-Lab/) | Reflected, stored, attribute-based, and DOM cross-site scripting |
| [`banksync`](banksync/) | Cross-site request forgery in banking actions |
| [`logic-bugs-lab`](logic-bugs-lab/) | Price and quantity validation, coupon stacking, and checkout workflow |

## Run a lab

Install Docker with Docker Compose, then run one lab at a time from its folder:

```sh
cd SQLi-lab
docker compose up --build
```

Open the local address listed in that lab's README. Most labs use port `8080`;
`SSRF-lab` and `logic-bugs-lab` use `8081`. The labs share these host ports, so
stop one before starting another. Stop a lab with `Ctrl+C`, then run
`docker compose down` from that lab's folder.

## Safety

These applications contain deliberate vulnerabilities and are for education
and local practice only. Do not expose them to the internet, deploy them in
production, or use real accounts or data.
