# Registrazione e login in PHP

Progetto per esercitarsi con HTML, PHP 8, JavaScript e MySQL. Apri il sito da un server PHP locale. L’app usa l’estensione `mysqli`.

## Avvio su Mac

1. Estrai lo ZIP e apri nel Terminale la cartella `php-verifica`. Puoi scrivere `cd ` (con uno spazio finale), trascinare la cartella nel Terminale e premere Invio.
2. Se usi Homebrew e ti mancano PHP o MySQL, esegui `brew install php mysql`. Se MySQL è già avviato con un’altra installazione, usa quella. Per avviare MySQL installato con Homebrew, esegui `brew services start mysql`.
3. Controlla che il Terminale trovi PHP con `php -v` e che `php -m` elenchi `mysqli`.
4. Importa lo schema dalla cartella del progetto. Usa l’account MySQL che ha il permesso di creare il database. Con `-p`, MySQL chiede la password. Se l’account è configurato senza password, premi Invio al prompt.

   ```sh
   mysql -h 127.0.0.1 -u root -p < database.sql
   ```

5. In `connessione.php` imposta host, utente e password del tuo MySQL. Lascia `verifica_php` come nome del database se hai importato lo schema così com’è. Per una porta diversa da quella predefinita, aggiungila come quinto argomento a `new mysqli(...)` e usa `-P` seguito dalla stessa porta nel comando di importazione.
6. Avvia il server dalla cartella del progetto e apri [la pagina iniziale](http://127.0.0.1:8000) nel browser. Premi Ctrl+C nel Terminale per fermarlo.

   ```sh
   php -S 127.0.0.1:8000
   ```

## Ordine di lettura

1. **database.sql → connessione.php**. Crea il database e la tabella, poi guarda come PHP si collega con mysqli.
2. **registrazione.php → script.js → inserisci.php**. Segui gli attributi `name` degli input fino a `$_POST`. Confronta la validazione JS con i controlli PHP, poi individua `password_hash` e l’`INSERT` con i segnaposto `?`.
3. **index.php → login.php → area.php → logout.php**. Segui il secondo POST, il `SELECT` con parametro, `password_verify` e i dati salvati in `$_SESSION`. Guarda come il logout rimuove la sessione.
4. **script.js → verifica.php**. Segui lo username dalla richiesta GET a `$_GET`, poi dal risultato della query alla risposta JSON e al messaggio nel browser. Il controllo è informativo. Il vincolo `UNIQUE` fa rispettare la disponibilità al momento dell’INSERT.

## Prova pratica

- Prima di accedere, apri `/area.php`. Dovresti tornare alla pagina di login.
- Scegli uno username nuovo, per esempio `marta_01`, e premi **Verifica disponibilità**. Prova a inviare il modulo con una password troppo corta, poi registrati con una valida.
- Torna alla registrazione e verifica lo stesso username. Dovrebbe risultare occupato. Anche un nuovo tentativo di registrarlo deve essere respinto.
- Prova un login con password errata, poi accedi con quella giusta. Premi **Esci** e riapri `/area.php` per verificare che serva di nuovo il login.

Il progetto è pensato per esercitarsi in locale.
