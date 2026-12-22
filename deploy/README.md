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

Microsoft Entra sign-in is being moved to the ASP.NET backend. The login page displays an unavailable message until the backend endpoints are ready. The registered redirect URI remains https://lernzeit.datwick.at/callback.php and the example nginx configuration forwards that path to the backend on port 8080. Enable this routing together with the backend authentication implementation. The frontend no longer handles the authorization callback or needs Entra settings.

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
