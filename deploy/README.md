# Lernzeit Frontend: Deployment

This folder contains everything needed to run the PHP frontend with Docker, either locally or on a server.

| Folder | Contents |
|---|---|
| `deploy/frontend/` | PHP frontend |
| `deploy/nginx/` | Example vHost for the server |

Requirement: Docker with Compose (Docker Desktop or Docker Engine). The frontend serves the PHP pages and does not require Microsoft credentials or Composer.

Run all commands from the **root of the repository**. They work the same in PowerShell and Bash unless stated otherwise.

## 1. Create the Docker network (once)

```
docker network create lernzeit
```

If Docker reports `already exists`, the network is already there, for example because the backend is already set up. That is not an error. The network is needed even if the backend runs elsewhere, because the Compose file uses it.

## Microsoft sign-in

The backend handles the Microsoft sign-in, the frontend only starts it. No Microsoft credentials are needed here.

- The sign-in button opens `/api/auth/login`. After the sign-in, the backend sends the user to `/index.php`, or to `/pages/login/login.php?error=denied` or `?error=failed`.
- The session cookie `lernzeit-session` belongs to the backend. `auth/session.php` passes it to `GET /api/me` and stores the answer in `$user`. `callBackend()` in `auth/backend.php` does the same for other backend calls.
- `BACKEND_URL` in `deploy/frontend/docker-compose.yml` is the address of the backend inside the Docker network. Change it if the backend runs elsewhere.
- While a page is open, `auth/keepalive.js` calls `/api/me` when the page loads and every 5 minutes, so the session lasts as long as the tab stays open.
- Browser and backend must share one domain. nginx therefore passes `/callback.php` and `/api/` to the backend, see `deploy/nginx/frontend.conf`. Without nginx the pages work, but nobody can sign in.

## 2. Build and start the frontend image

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

- The Compose folder lives in /opt/lernzeit/frontend.
- Automatic deployment needs a GitHub self-hosted runner with the label `lernzeit` on the server.
- nginx: copy `deploy/nginx/frontend.conf` to `/etc/nginx/sites-available/`, change `server_name` to the real domain and enable it:

```
sudo ln -s /etc/nginx/sites-available/frontend.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
sudo certbot --nginx -d <domain>
```

`certbot` obtains the Let's Encrypt certificate and adds HTTPS to the vHost by itself.
