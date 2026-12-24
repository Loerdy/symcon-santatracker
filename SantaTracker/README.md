# SantaTracker

Zeigt in einer Kachel, wo der Weihnachtsmann gerade ist und wann er bei euch vorbeikommt.

## Inhalt

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Kompatibilität](#3-kompatibilität)
4. [Installation](#4-installation)
5. [Einstellungen](#5-einstellungen)
6. [Statusvariablen](#6-statusvariablen)
7. [Visualisierung](#7-visualisierung)
8. [PHP-Befehle](#8-php-befehle)
9. [Fehlerbehebung](#9-fehlerbehebung)

## 1. Funktionsumfang

- Berechnet die Position des Weihnachtsmanns jede Sekunde direkt in der Kachel
- Berechnet Ankunftszeit und Entfernung für euer Zuhause
- Verschiebt auf Wunsch die gesamte Route, sodass er bei Dunkelheit oder zu einer festen Uhrzeit bei euch ist
- Lädt die Route regelmäßig neu und verwendet ohne Internet die gespeicherte oder die mitgelieferte Route
- Legt auf Wunsch Variablen an, z. B. für eigene Abläufe an Heiligabend

## 2. Voraussetzungen

- Symcon ab Version 8.1
- Kachel-Visualisierung

## 3. Kompatibilität

Es ist kein Gerät und kein Benutzerkonto nötig. Die Texte gibt es auf Deutsch und Englisch.

## 4. Installation

In Module Control über „+“ die Adresse `https://github.com/Loerdy/symcon-santatracker` hinzufügen. Danach über „Instanz hinzufügen“ die Instanz „SantaTracker“ anlegen.

## 5. Einstellungen

| Einstellung | Standard | Beschreibung |
| --- | --- | --- |
| Standort der Kern-Instanz "Location" verwenden | an | Zuhause ist der in „Location“ eingetragene Standort. Änderungen dort werden sofort übernommen. |
| Zuhause | leer | Eigene Position. Nur sichtbar, wenn der Standort aus „Location“ nicht verwendet wird. |
| Ankunftszeit | Laut Route von Google | Siehe nächste Tabelle |
| Ankunft bei uns an Heiligabend | 18:00 Uhr | Wunschzeit. Nur sichtbar bei „Eigene Uhrzeit“. Zeiten vor 12 Uhr gelten für die Nacht zum 25. Dezember. |
| Schnee auf der Kachel rieseln lassen | aus | Schneefall über der Kachel. Entfällt auf Geräten, auf denen Animationen reduziert sind. |
| Variablen anlegen | aus | Legt drei Variablen an, siehe [Statusvariablen](#6-statusvariablen). |

| Ankunftszeit | Bedeutung |
| --- | --- |
| Laut Route von Google | Zeitpunkt, an dem die Route eurem Zuhause am nächsten kommt. In Deutschland ist das meist um Mitternacht. |
| Bei Dunkelheit | Ende der nautischen Dämmerung am 24. Dezember, berechnet aus eurem Standort. In Berlin ist das z. B. 17:21 Uhr. Die gesamte Route verschiebt sich entsprechend. |
| Eigene Uhrzeit | Die gesamte Route verschiebt sich so, dass die Wunschzeit passt. |

Die Schaltfläche **Route jetzt aktualisieren** lädt die Route sofort neu.

## 6. Statusvariablen

Die Variablen entstehen nur, wenn „Variablen anlegen“ eingeschaltet ist. Sie werden jede Minute aktualisiert. Beim Ausschalten werden sie gelöscht.

| Ident | Name | Typ | Beschreibung |
| --- | --- | --- | --- |
| Position | Ort | String | Aktueller oder nächster Ort |
| Arrival | Ankunft | Integer | Ankunft bei euch als Zeitstempel |
| Distance | Entfernung (km) | Integer | Entfernung zu eurem Zuhause |

## 7. Visualisierung

Die Kachel passt sich der Größe an. Ab Symcon 9.1 zeigt auch die maximierte Kachel die Karte. Ältere Versionen zeigen dort die Listenansicht von Symcon.

## 8. PHP-Befehle

`string SANTA_UpdateRoute(int $InstanzID)`
Lädt die Route sofort neu und liefert eine Meldung zurück.

`void SANTA_Refresh(int $InstanzID)`
Lädt die Route nur, wenn sie veraltet ist, und aktualisiert Kachel und Variablen. Wird auch vom Timer verwendet.

`void SANTA_UpdateVariables(int $InstanzID)`
Aktualisiert die Statusvariablen, sofern sie angelegt sind. Wird auch vom Timer verwendet.

```php
echo SANTA_UpdateRoute(12345);
```

## 9. Fehlerbehebung

| Problem | Lösung |
| --- | --- |
| „Keine Position für Zuhause vorhanden“ | In der Kern-Instanz „Location“ einen Standort eintragen oder in der Instanz eine eigene Position wählen. |
| „Route konnte nicht geladen werden“ | Internetzugriff des Symcon-Servers prüfen. Die Kachel läuft mit der gespeicherten Route weiter. Details stehen im Debug der Instanz. |
| Orte erscheinen auf Englisch | Die mitgelieferte Ersatzroute ist englisch. Mit „Route jetzt aktualisieren“ die deutsche Route laden. |
| Es schneit nicht | Prüfen, ob am Anzeigegerät Animationen reduziert sind. |
| Die maximierte Kachel zeigt nur eine Liste | Die Karte erscheint dort erst ab Symcon 9.1. |
