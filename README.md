# Laravel 003 - Augusto Borrello

## Descrizione

Questo progetto Laravel rappresenta un piccolo sito di viaggi sviluppato utilizzando controller, rotte statiche, rotte parametriche e array associativi.

Il sito mostra una lista di destinazioni di viaggio e permette di visualizzare il dettaglio di ogni viaggio tramite uno slug nell'URL.

## Struttura del progetto

### Pagine statiche

* Homepage
* Chi siamo
* Destinazioni
* Contatti

### Pagine dinamiche

* Dettaglio del singolo viaggio
  `/destinazioni/{slug}`

## Tecnologie utilizzate

* Laravel
* PHP
* Blade Template Engine
* Bootstrap

## Funzionalità principali

* Utilizzo di Controller
* Utilizzo di array associativi
* Rotte statiche
* Rotte parametriche
* Verifica dello slug
* Gestione errori con pagina 404

## Esempio URL

```
/destinazioni/parigi
/destinazioni/tokyo
/destinazioni/new-york
```

Se viene inserito uno slug non valido (es. `/destinazioni/marte`) viene mostrata la pagina **404**.

## Autore

Augusto Borrello
