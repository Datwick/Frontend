# Lernzeit Frontend: Deployment

This folder contains everything needed to run the PHP frontend with Docker, either locally or on a server.

| Folder | Contents |
|---|---|
| `deploy/frontend/` | PHP frontend |
| `deploy/nginx/` | Example vHost for the server |

Requirement: Docker with Compose (Docker Desktop or Docker Engine). The frontend needs a reachable backend. The backend can run on the same host (see `deploy/README.md` in the backend repository) or anywhere else.

Run all commands from the **root of the repository**. They work the same in PowerShell and Bash unless stated otherwise.

## 1. Create the Docker network (once)

```
docker network create lernzeit
```

If Docker reports `already exists`, the network is already there, for example because the backend is already set up. That is not an error. The network is needed even if the backend runs elsewhere, because the Compose file uses it.

## 2. Create the `.env` file

Copy `.env.example` to `.env` and fill it in.

PowerShell:

```
Copy-Item deploy/frontend/.env.example deploy/frontend/.env
```

Bash:

```
cp deploy/frontend/.env.example deploy/frontend/.env
```

What goes where:

| Value | Contents |
|---|---|
| `TENANT_ID`, `CLIENT_ID`, `CLIENT_SECRET` | from the app registration in Entra |
| `REDIRECT_URI` | `http://localhost:8081/callback.php` locally, `https://lernzeit.datwick.at/callback.php` on a server. The same address must be registered as a redirect URI in Entra. |
| `API_SCOPE` | Leave empty for now. Only set `api://<client ID>/access_as_user` (the same client ID as above) once the app registration exposes this scope, see "Tokens for the backend". |
| `BACKEND_URL` | URL of the backend. `http://lernzeit-backend:8080` if the backend container runs on the same host in the `lernzeit` network, otherwise the URL under which the backend is reachable, e.g. `https://<backend-domain>`. Required: the sign-in asks the backend for the role. |

Never commit .env files.

### Microsoft sign-in for BS Linz 2

Register a single-tenant **Web** application in the school's Microsoft Entra tenant. Register the exact callback URL from REDIRECT_URI. Use the tenant and application GUIDs and the secret value in the private environment file.

Add the delegated Microsoft Graph permissions `openid`, `profile`, `offline_access` and `User.Read` and grant admin consent. No app roles are needed: the backend decides the role. Accounts without a role are denied.

Optional: under **Expose an API**, set the Application ID URI to `api://<client ID>`, add the scope `access_as_user`, add it under **API permissions** and grant admin consent. Then set `API_SCOPE`.

The sign-in flow uses OpenID Connect with PKCE. After the return from Microsoft, `callback.php` calls `GET /api/me` on the backend and stores the role it returns. If the backend answers 403, the account is denied. If it cannot be reached, the sign-in fails.

The PHP session has no fixed end. It ends on logout or 15 minutes after the last request. While a page is open, `auth/keepalive.js` calls `auth/keepalive.php` every 5 minutes, so the session lasts as long as the tab stays open.

### Tokens for the backend

All backend calls go through `callBackend()` in `auth/backend.php`, e.g. `callBackend('GET', '/api/classes', $_SESSION)`. The tokens stay in the PHP session and never reach the browser.

| `API_SCOPE` | Sign-in requests | `Authorization: Bearer` | `X-Graph-Token` |
|---|---|---|---|
| empty | `openid profile offline_access User.Read` | ID token | Microsoft Graph access token |
| set | `openid profile offline_access` and the API scope | access token for the API | not sent |

One minute before the tokens expire, `callBackend()` renews them with the refresh token. If Microsoft refuses, for example because the account was disabled, it returns 401 without calling the backend. The page should then end the session and show the sign-in.

Switching only means changing `API_SCOPE` in the `.env` and restarting the container. Emptying it switches back.

### Callback diagnostics

Each request to /callback.php creates one JSON file in deploy/frontend/callback-data/ on the host. The next successful write removes the oldest entries above 1,000 files. Logging failures go to the container error log and leave the login redirect intact.

For temporary diagnostics, the callback records the URI with its query string, the client IP supplied by nginx, all headers available to PHP, GET and POST fields, the first 64 KiB of the raw request body and the sign-in result. The body_truncated flag indicates when the body exceeds this limit.

These files can contain personal data, cookies and authorization codes in plain text. New files are created with owner-only permissions (0600 on Linux). Keep the directory outside any public web root, restrict access to existing files and remove the logs when troubleshooting ends. Rotation limits the file count, not the retention period.

## 3. Build and start the frontend image

The image is not pulled from a registry, it is built locally. If the `Dockerfile` is not in the repository root, replace `.` with the path to it.

```
docker build -t lernzeit-frontend:latest .
docker compose -f deploy/frontend/docker-compose.yml up -d
```

The frontend then runs on `http://localhost:8081`.

## Stopping

```
docker compose -f deploy/frontend/docker-compose.yml down
```

## Additionally on a server

- The Compose folder lives in `/opt/lernzeit/frontend`, the `.env` file with `chmod 600`.
- Automatic deployment needs a GitHub self-hosted runner with the label `lernzeit` on the server.
- nginx: copy `deploy/nginx/frontend.conf` to `/etc/nginx/sites-available/`, change `server_name` to the real domain and enable it:

```
sudo ln -s /etc/nginx/sites-available/frontend.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
sudo certbot --nginx -d <domain>
```

`certbot` obtains the Let's Encrypt certificate and adds HTTPS to the vHost by itself.
