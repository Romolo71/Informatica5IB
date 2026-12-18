#!/usr/bin/env bash
set -euo pipefail

root=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)
port=${PHP_GUI_PORT:-8080}

if [[ ! -f "$root/index.php" ]]; then
    printf 'Metti devGui.sh accanto al file index.php della GUI.\n' >&2
    exit 1
fi

if [[ ! -f "$root/db.sh" ]]; then
    printf 'Manca db.sh: mettilo accanto a questo script.\n' >&2
    exit 1
fi
source "$root/db.sh"

if [[ ! $port =~ ^[0-9]{1,5}$ ]] || (( 10#$port < 1 || 10#$port > 65535 )); then
    printf 'PHP_GUI_PORT deve essere un numero tra 1 e 65535.\n' >&2
    exit 2
fi
port=$((10#$port))

# Su macOS avvia Docker Desktop se il motore non risponde.
if [[ $(uname -s) == Darwin ]]; then
    if ! command -v docker >/dev/null 2>&1 && [[ -x "$HOME/.docker/bin/docker" ]]; then
        export PATH="$HOME/.docker/bin:$PATH"
    fi
    if ! docker info >/dev/null 2>&1; then
        printf 'Avvio Docker Desktop. Completa eventuali richieste nella sua finestra.\n'
        if ! open -a Docker; then
            printf 'Impossibile aprire Docker Desktop. Verifica che sia installato.\n' >&2
            exit 1
        fi
        deadline=$((SECONDS + 120))
        until docker info >/dev/null 2>&1; do
            if (( SECONDS >= deadline )); then
                printf 'Docker non è pronto dopo 120 secondi. Controlla Docker Desktop e riprova.\n' >&2
                exit 1
            fi
            sleep 2
        done
    fi
fi

if ! command -v docker >/dev/null; then
    printf 'Docker non trovato. Su Kali puoi installarlo con sudo apt install docker.io.\n' >&2
    exit 1
fi

if ! docker info >/dev/null; then
    if (( EUID != 0 )); then
        printf 'Se Docker segnala un errore di permessi, prova sudo bash devGui.sh dalla cartella php/.\n' >&2
    fi
    exit 1
fi

# Con sudo, mantieni l'utente originale per i file scritti dai progetti.
uid=${SUDO_UID:-$(id -u)}
gid=${SUDO_GID:-$(id -g)}

# Uso la stessa immagine di dev.sh: quella base non ha pdo_mysql per parlare con il database.
printf 'Preparo PHP 8.3. La prima build può richiedere qualche minuto.\n'
image=$(docker build --quiet - <<'DOCKERFILE'
FROM php:8.3-cli
RUN docker-php-ext-install pdo_mysql mysqli \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug
DOCKERFILE
)

start_database
# Carico i file .sql di tutti i progetti.
for directory in "$root"/*/; do
    import_sql "${directory%/}"
done

printf 'GUI disponibile all’avvio su http://127.0.0.1:%s/ (Ctrl+C per fermarla).\n' "$port"
exec docker run --rm --init \
    --network "$network" \
    --publish "127.0.0.1:$port:8000" \
    --volume "$root:/app" \
    --workdir /app \
    --user "$uid:$gid" \
    "$image" php -d display_errors=1 -S 0.0.0.0:8000