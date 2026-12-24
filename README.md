# Santa Tracker für IP-Symcon

Kachel für die Kachel-Visualisierung (HTML-SDK): zeigt live, wo der Weihnachtsmann gerade ist und wann er bei uns vorbeikommt.

Voraussetzung: IP-Symcon ab 8.1

## Installation

**Über Module Control:** Ordnerinhalt in ein eigenes Git-Repository legen und dessen URL in der Kern-Instanz "Modules" über "+" hinzufügen.

**Lokal:** Den Ordner `symcon-santatracker` in das Verzeichnis `modules` der Symcon-Installation kopieren und den Symcon-Dienst neu starten.

Danach "Instanz hinzufügen" → "SantaTracker".

## Einstellungen

| Einstellung | Bedeutung |
| --- | --- |
| Standort der Kern-Instanz "Location" verwenden | Standardmäßig an: Zuhause ist der in "Location" eingetragene Standort. Änderungen dort werden sofort übernommen. |
| Zuhause | Eigene Position für Ankunftszeit und Entfernung. Nur sichtbar, wenn der Standort aus "Location" nicht verwendet wird. |
| Ankunftszeit | "Laut Route von Google", "Bei Dunkelheit" (Ende der nautischen Dämmerung am 24. Dezember, aus dem Standort berechnet) oder "Eigene Uhrzeit". Die letzten beiden verschieben die gesamte Route. Bei eigenen Uhrzeiten gelten Zeiten vor 12 Uhr für die Nacht zum 25. Dezember. |
| Schnee auf der Kachel rieseln lassen | Optional, standardmäßig aus. Entfällt auf Geräten, auf denen Animationen reduziert sind. |
| Variablen anlegen | Optional, standardmäßig aus: Ort, Ankunft, Entfernung (km). Belegt 3 Variablen. |

## Maximierte Kachel

Ab Symcon 9.1 zeigt auch die maximierte Kachel die Karte. Ältere Versionen zeigen dort immer die Listenansicht von Symcon.

## Funktionen

- `SANTA_UpdateRoute(int $InstanzID): string` – Route sofort neu laden
- `SANTA_Refresh(int $InstanzID): void` – Route bei Bedarf laden, Kachel aktualisieren (Timer)
- `SANTA_UpdateVariables(int $InstanzID): void` – Variablen aktualisieren (Timer)

## Datenquelle

Die Route stammt aus Googles Santa Tracker. Es gibt dafür keine offizielle, dokumentierte Schnittstelle. Die Zeiten in der Datei stammen von 2019 und werden auf das laufende Jahr gelegt. Ist die Datei nicht erreichbar, verwendet das Modul die zuletzt geladene oder die mitgelieferte Route (`libs/route.json`, englische Ortsnamen). Vor einer Veröffentlichung im Module Store die Nutzungsrechte an den Routendaten klären.

Kartenumrisse: Natural Earth (gemeinfrei).
