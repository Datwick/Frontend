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
| `API_SCOPE` | `api://<client ID of the backend>/access_as_user` |
| `BACKEND_URL` | URL of the backend. `http://lernzeit-backend:8080` if the backend container runs on the same host in the `lernzeit` network, otherwise the URL under which the backend is reachable, e.g. `https://<backend-domain>` |

Never commit .env files.

### Microsoft sign-in for BS Linz 2

Register a single-tenant **Web** application in the school's Microsoft Entra tenant. Register the exact callback URL from REDIRECT_URI. Use the tenant and application GUIDs and the secret value in the private environment file.

Create two app roles for users and groups with values `Student` and `Teacher`. In Enterprise applications, enable **Assignment required** and assign only verified BS Linz 2 students and teachers to their respective roles. The application checks the tenant and either role in the ID token. Test both roles and an unassigned account before release.

The sign-in flow uses OpenID Connect with PKCE. The PHP session ends on local logout or after at most one hour. API_SCOPE and BACKEND_URL are reserved for future API integration.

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
