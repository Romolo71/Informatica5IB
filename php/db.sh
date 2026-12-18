# Questo file viene usato da dev.sh e devGui.sh: non va lanciato da solo.
# Contiene le funzioni per avviare il database e caricare i file .sql.

network=php-dev
database=php-dev-db

# Eseguo MariaDB dentro il container del database.
db_client() {
    docker exec -i "$database" mariadb -uroot --default-character-set=utf8mb4 "$@"
}

# Avvio il database e aspetto che sia pronto.
# I dati restano salvati nel volume php-dev-db-data.
start_database() {
    if ! docker network inspect "$network" >/dev/null 2>&1; then
        docker network create "$network" >/dev/null
    fi
    if docker container inspect "$database" >/dev/null 2>&1; then
        docker start "$database" >/dev/null
    else
        printf 'Creo il database. La prima volta può richiedere qualche minuto.\n'
        # Password di root vuota: va bene solo in locale. Nessuna porta è pubblicata.
        docker run --detach --name "$database" \
            --network "$network" --network-alias db \
            --env MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 \
            --volume php-dev-db-data:/var/lib/mysql \
            mariadb:11.4 >/dev/null
    fi
    local deadline=$((SECONDS + 90))
    until docker exec "$database" healthcheck.sh --connect >/dev/null 2>&1; do
        if (( SECONDS >= deadline )); then
            printf 'Il database non è pronto. Controlla con: docker logs %s\n' "$database" >&2
            exit 1
        fi
        sleep 1
    done
    printf 'Database pronto.\n'
}

# Carico i file .sql che si trovano nella cartella di un progetto.
# Ogni file viene caricato una volta sola, così non rischio di cancellare i dati.
# Uso: import_sql <cartella-del-progetto>
import_sql() {
    local file name key found
    db_client -e 'CREATE DATABASE IF NOT EXISTS php_dev;
        CREATE TABLE IF NOT EXISTS php_dev.sql_caricati (chiave VARCHAR(50) PRIMARY KEY)' </dev/null
    for file in "$1"/*.sql; do
        [[ -f "$file" ]] || continue
        name="${1##*/}/${file##*/}"
        # Trasformo il nome in un codice di soli numeri, sicuro da usare nella query.
        key=$(printf '%s' "$name" | cksum | tr ' ' '-')
        found=$(db_client -N -e "SELECT COUNT(*) FROM php_dev.sql_caricati WHERE chiave = '$key'" </dev/null)
        if [[ $found != 0 ]]; then
            continue
        fi
        if db_client < "$file"; then
            db_client -e "INSERT INTO php_dev.sql_caricati VALUES ('$key')" </dev/null
            printf 'Caricato %s\n' "$name"
        else
            printf 'Errore nel file %s: lo salto. Correggilo e riavvia.\n' "$name" >&2
        fi
    done
}