# 🧩 DESCRIZIONE DEL PLUGIN DA REALIZZARE

Crea un form personalizzato (senza utilizzare plugin di form) che venga visualizzato nel frontend tramite shortcode o blocco Gutenberg.
Il form deve permettere agli utenti di inviare un feedback o messaggio generico.

## Il form deve contenere i seguenti campi obbligatori

- Titolo: "Submit your feedback"
- Nome
- Cognome
- Email
- Oggetto
- Messaggio

Il form deve essere accessibile sia a utenti loggati che a visitatori non loggati.
Se l’utente è loggato, i campi Nome, \*\*Cognome ed Email devono essere precompilati automaticamente.

L’invio del form deve avvenire tramite AJAX, e i dati devono essere \*\*salvati nel database di WordPress.
Puoi scegliere se utilizzare una tabella personalizzata oppure le tabelle esistenti: entrambe le soluzioni sono accettabili, purché rispettino i requisiti.

Dopo l’invio del form, il contenuto del modulo deve essere sostituito con il messaggio:

> "Thank you for sending us your feedback"

---

### 📋 Visualizzazione delle entries

Crea un secondo shortcode o blocco Gutenberg per mostrare un elenco dei messaggi inviati, contenente:

- Nome
- Cognome
- Email
- Oggetto

L’elenco deve essere visibile solo agli amministratori.
Se un utente non autorizzato tenta di accedere, deve essere mostrato il messaggio:

> "You are not authorized to view the content of this page."

Per gli amministratori, cliccando su un elemento della lista deve essere visualizzato, sotto la lista, il \*\*dettaglio completo del messaggio (tutti i campi).

Se ci sono più di 10 voci, abilita la **paginazione, che deve funzionare** tramite AJAX.
Le entries non devono essere precaricate ma caricate solo al clic.
I dati non devono essere visibili o ricercabili da utenti non amministratori.

---

### 🎨 Aspetto grafico

- Il form e la lista devono essere stilizzati per la visualizzazione desktop.
- Non è richiesto il design responsive.
- Non è consentito utilizzare la libreria Datatables.

---

### 🧭 Standard di codifica

È richiesto il rispetto di uno standard di codifica.

Si consiglia lo standard di WordPress (WP Coding Standard), ma è accettato anche un altro standard se viene dichiarato e applicato in modo coerente in tutto il progetto.

---

### SHORTCODE

- [wpsmartfeedback_form] - Visualizza il modulo di invio feedback.
- [wpsmartfeedback_list] - Visualizza l'elenco dei feedback riservati agli amministratori.
