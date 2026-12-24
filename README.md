# Santa Tracker für Symcon

Live-Kachel für die Kachel-Visualisierung: Sie zeigt an Heiligabend, wo der Weihnachtsmann gerade ist und wann er bei euch vorbeikommt.

![Kachel mit Weltkarte, Schlitten und Ankunftszeit](imgs/kachel.png)

*Vorschau aus dem Browser. Titel und Abstände können in der Visualisierung etwas anders aussehen.*

- Weltkarte mit Schlitten, besuchten Orten und eurem Zuhause
- Aktueller Ort, Entfernung und verteilte Geschenke
- Ankunftszeit laut Route, bei Dunkelheit oder zu eurer Wunschzeit
- Außerhalb des Flugs ein Countdown bis zum Start
- Auf Wunsch rieselnder Schnee

## Module

| Modul | Beschreibung |
| --- | --- |
| [SantaTracker](SantaTracker/README.md) | Kachel mit Karte, Position und Ankunftszeit. Hier stehen auch alle Einstellungen und PHP-Befehle. |

## Voraussetzungen

- Symcon ab Version 8.1 mit Kachel-Visualisierung
- Ab Symcon 9.1 zeigt auch die maximierte Kachel die Karte. Ältere Versionen zeigen dort die Listenansicht.
- Internetzugriff ist nicht zwingend nötig, eine Ersatzroute liegt bei.

## Schnellstart

1. In der Kern-Instanz „Modules“ (Module Control) über „+“ diese Adresse hinzufügen:
   `https://github.com/Loerdy/symcon-santatracker`
2. Über „Instanz hinzufügen“ eine Instanz „SantaTracker“ anlegen.
3. Prüfen, ob in der Kern-Instanz „Location“ euer Standort eingetragen ist. Er wird automatisch als Zuhause verwendet.
4. Die Instanz in der Kachel-Visualisierung anzeigen.

## Datenquellen

- **Route:** Die Route stammt aus Googles Santa Tracker. Das Modul lädt sie als Datei von einem Google-Server. Euer Standort wird dabei nicht übertragen. Die Zeiten stammen von 2019 und werden auf das laufende Jahr gelegt.
- **Kartenumrisse:** Natural Earth (gemeinfrei)

Dieses Projekt steht in keiner Verbindung zu Google.

## Fehler und Wünsche

Bitte als [Issue auf GitHub](https://github.com/Loerdy/symcon-santatracker/issues) melden, am besten mit Symcon-Version und Screenshot.
