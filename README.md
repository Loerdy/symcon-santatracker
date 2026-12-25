# Santa Tracker für Symcon

[English documentation](SantaTracker/README_EN.md)

Live-Kachel für die Kachel-Visualisierung: Sie zeigt an Heiligabend, wo der Weihnachtsmann gerade ist und wann er bei euch vorbeikommt.

![Kachel mit Weltkarte, Schlitten und Ankunftszeit](imgs/kachel.png)

*Vorschau aus dem Browser. Titel und Abstände können in der Visualisierung etwas anders aussehen.*

- Weltkarte mit Schlitten, besuchten Orten und eurem Zuhause
- Aktueller Ort, Entfernung und verteilte Geschenke
- Ankunftszeit laut Route, bei Dunkelheit oder zu eurer Wunschzeit
- Außerhalb des Flugs ein Countdown bis zum Start
- Auf Wunsch rieselnder Schnee
- Auf Wunsch nach Weihnachten ein Neujahrszähler in drei Darstellungen

## Module

| Modul | Beschreibung |
| --- | --- |
| [SantaTracker](SantaTracker/README.md) | Kachel mit Karte, Position und Ankunftszeit. Hier stehen auch alle Einstellungen und PHP-Befehle. |

## Voraussetzungen

- Symcon ab Version 8.1 mit Kachel-Visualisierung
- Ab Symcon 9.1 zeigt auch die maximierte Kachel die Karte. Ältere Versionen zeigen dort die Listenansicht.
- Internetzugriff ist nicht nötig.

## Schnellstart

1. In der Kern-Instanz „Modules“ (Module Control) über „+“ diese Adresse hinzufügen:
   `https://github.com/Loerdy/symcon-santatracker`
2. Über „Instanz hinzufügen“ eine Instanz „SantaTracker“ anlegen.
3. Prüfen, ob in der Kern-Instanz „Location“ euer Standort eingetragen ist. Er wird automatisch als Zuhause verwendet.
4. Die Instanz in der Kachel-Visualisierung anzeigen.

## Datenquellen

- **Route:** Eigene, für dieses Modul erstellte Route mit 400 Orten in 173 Ländern und Gebieten. Sie führt von Ost nach West, sodass der Weihnachtsmann überall am späten Abend ankommt. Die Geschenkezahlen sind ausgedacht.
- **Orte und Kartenumrisse:** [Natural Earth](https://www.naturalearthdata.com) (gemeinfrei)

Das Modul lädt nichts aus dem Internet und überträgt keine Daten.

## Fehler und Wünsche

Bitte als [Issue auf GitHub](https://github.com/Loerdy/symcon-santatracker/issues) melden, am besten mit Symcon-Version und Screenshot.

## Lizenz

[MIT](LICENSE)
