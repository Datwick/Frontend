setInterval(() => fetch("/auth/keepalive.php", { method: "POST" }).catch(() => {}), 5 * 60 * 1000);
