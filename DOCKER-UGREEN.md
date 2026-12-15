# Run ShPaws on a UGREEN NAS

This deployment uses Docker Compose, Apache, and SQLite. The database and uploaded files are stored in Docker-managed volumes and survive container rebuilds.

## Prepare the project

1. Add the Docker files to the project and push the changes to GitHub, or copy the project folder to a shared folder on the NAS.
2. In UGREEN's Container Manager, create a Compose project from the folder containing `docker-compose.yml`. If using a terminal instead, run these commands from that folder.
3. Create a `.env` file next to `docker-compose.yml` using `.env.example` as a starting point. Set `APP_URL` to the NAS address and port, for example `http://192.168.1.20:8080`. Keep `APP_DEBUG=false` and `APP_ENV=production`.
4. Generate an application key from the project folder:

   ```sh
   docker compose run --rm --entrypoint php app artisan key:generate --show
   ```

   Put the printed `base64:...` value in `.env` as `APP_KEY=base64:...`. Configure any Stripe and mail credentials in `.env` if the corresponding features are needed.

## Start and update

Start the app:

```sh
docker compose up -d --build
```

Open `http://<NAS-IP>:8080` on your network. To deploy later code changes, update the project files (for example, `git pull` in the project folder) and run `docker compose up -d --build` again. Database migrations run when the container starts.

Do not run `docker compose down -v` for routine updates; `-v` deletes the persistent database and uploads. The Docker image intentionally excludes the local `database.sqlite`, so this creates a fresh database on first start. Back up or migrate local data separately if it needs to be retained.

For access from outside your home network, configure HTTPS through a trusted reverse proxy rather than exposing the app directly over plain HTTP.
