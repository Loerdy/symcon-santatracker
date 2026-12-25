# SantaTracker

Deutsch | [English](README_EN.md)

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
10. [Datenquellen und Lizenz](#10-datenquellen-und-lizenz)

## 1. Funktionsumfang

- Berechnet die Position des Weihnachtsmanns jede Sekunde direkt in der Kachel
- Berechnet Ankunftszeit und Entfernung für euer Zuhause
- Verschiebt auf Wunsch die gesamte Route, sodass er bei Dunkelheit oder zu einer festen Uhrzeit bei euch ist
- Bringt eine eigene Route mit 400 Orten mit und kommt ohne Internet aus
- Legt auf Wunsch Variablen an, z. B. für eigene Abläufe an Heiligabend
- Wird auf Wunsch nach Weihnachten automatisch zum Neujahrszähler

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
| Ankunftszeit | Laut Route | Siehe nächste Tabelle |
| Ankunft bei uns an Heiligabend | 18:00 Uhr | Wunschzeit. Nur sichtbar bei „Eigene Uhrzeit“. Zeiten vor 12 Uhr gelten für die Nacht zum 25. Dezember. |
| Schnee auf der Kachel rieseln lassen | aus | Schneefall über der Kachel. Entfällt auf Geräten, auf denen Animationen reduziert sind. |
| Variablen anlegen | aus | Legt drei Variablen an, siehe [Statusvariablen](#6-statusvariablen). |
| Variablen für Neujahr anlegen | aus | Legt fünf Variablen mit der Zeit bis Neujahr an, siehe [Statusvariablen](#6-statusvariablen). Funktioniert auch ohne den Neujahrszähler in der Kachel. |
| Nach Weihnachten Neujahrszähler anzeigen | aus | Die Kachel wechselt selbst zum Neujahrszähler und danach zurück. Die folgenden Einstellungen sind nur dann sichtbar. |
| Darstellung | Neujahrswelle | Siehe [Neujahrszähler](#neujahrszähler) |
| Bild | keins | Medienobjekt mit eurem Bild (JPEG, PNG, GIF oder WebP bis 2 MB). Nur sichtbar bei „Eigenes Bild“. |
| Bild abdunkeln | 30 % | 0 bis 80 %. Macht den Countdown auf hellen Bildern besser lesbar. Nur sichtbar bei „Eigenes Bild“. |
| Anzeigen ab | 26. Dezember | 25., 26. oder 27. Dezember. Am 25. Dezember wechselt die Kachel erst, wenn Santa wieder am Nordpol ist. |
| Neujahrsgruß bis einschließlich | 1. Januar | 1., 2. oder 6. Januar. Danach erscheint wieder der Santa Tracker. |
| Feuerwerk | an | Kleine Feuerwerke auf der Weltkarte und ein großes in der ersten Stunde des Jahres. Entfällt auf Geräten, auf denen Animationen reduziert sind. |
| Skyline, Uhr und eigenes Bild: zur Weltkarte wechseln, sobald irgendwo das neue Jahr beginnt | aus | In Deutschland ist das an Silvester um 11 Uhr. Die Weltkarte bleibt dann bis zum Ende des Neujahrsgrußes stehen. Ohne Wirkung bei der Neujahrswelle. |

| Ankunftszeit | Bedeutung |
| --- | --- |
| Laut Route | Zeitpunkt, an dem die Route eurem Zuhause am nächsten kommt. In Deutschland ist das ungefähr zwischen 22 und 23:15 Uhr. |
| Bei Dunkelheit | Ende der nautischen Dämmerung am 24. Dezember, berechnet aus eurem Standort. In Berlin ist das z. B. 17:21 Uhr. Die gesamte Route verschiebt sich entsprechend. |
| Eigene Uhrzeit | Die gesamte Route verschiebt sich so, dass die Wunschzeit passt. |

## 6. Statusvariablen

Die Variablen entstehen nur, wenn die jeweilige Einstellung eingeschaltet ist. Sie werden zu jeder vollen Minute aktualisiert. Beim Ausschalten werden sie gelöscht.

**Variablen anlegen**

| Ident | Name | Typ | Beschreibung |
| --- | --- | --- | --- |
| Position | Ort | String | Aktueller oder nächster Ort |
| Arrival | Ankunft | Integer | Ankunft bei euch als Zeitstempel |
| Distance | Entfernung (km) | Integer | Entfernung zu eurem Zuhause |

**Variablen für Neujahr anlegen**

| Ident | Name | Typ | Beschreibung |
| --- | --- | --- | --- |
| NewYearCountdown | Zeit bis Neujahr | String | Restzeit als Text, z. B. „6 Tage 3 Std. 12 Min.“ |
| NewYearDays | Neujahr: Tage | Integer | Volle Tage bis Neujahr |
| NewYearHours | Neujahr: Stunden | Integer | Restliche Stunden, 0 bis 23 |
| NewYearMinutes | Neujahr: Minuten | Integer | Restliche Minuten, 0 bis 59 |
| NewYearDate | Neujahr | Integer | Neujahr, 0 Uhr, als Zeitstempel |

Gezählt wird das ganze Jahr. Ab Mitternacht stehen Tage, Stunden und Minuten auf 0 und der Text lautet „Frohes neues Jahr“. Das bleibt so bis zum Ende des Neujahrsgrußes, danach beginnt der Countdown zum nächsten Neujahr.

## 7. Visualisierung

Die Kachel passt sich der Größe an. In großen Ansichten ab etwa 900 × 500 Pixeln schwebt der Text oben rechts über der Karte. Er weicht in eine andere Ecke aus, solange er dort Schlitten oder Zuhause verdecken würde. Ab Symcon 9.1 zeigt auch die maximierte Kachel die Karte. Ältere Versionen zeigen dort die Listenansicht von Symcon.

### Neujahrszähler

![Drei der Darstellungen des Neujahrszählers: Weltkarte, Skyline und Uhr](../imgs/neujahr.png)

| Darstellung | Beschreibung |
| --- | --- |
| Neujahrswelle (Weltkarte) | Die Lichter gehen Ort für Ort an, sobald dort das neue Jahr beginnt. Dazu läuft der Countdown für euer Zuhause. |
| Skyline | Großer Countdown über einer Stadt bei Nacht. Bis Mitternacht leuchten immer mehr Fenster. |
| Uhr | Zeigt die aktuelle Uhrzeit. Der goldene Ring füllt sich bis zum Jahreswechsel. |
| Eigenes Bild | Großer Countdown auf einem eigenen Foto. Fehlt das Bild oder ist es ungeeignet, erscheint die Skyline. |

**Eigenes Bild einrichten:** Im Objektbaum über „Objekt hinzufügen“ ein Medienobjekt vom Typ Bild anlegen und das Foto hochladen. Danach in der Instanz „Eigenes Bild“ wählen und das Medienobjekt auswählen. Das Bild füllt die ganze Kachel, die Ränder werden je nach Form abgeschnitten. Für Wandpanels genügen etwa 1600 Pixel Breite. Wird das Bild im Medienobjekt ausgetauscht, aktualisiert sich die Kachel von selbst.

Bis 24 Stunden vor Mitternacht zählt die Kachel in Tagen und Stunden, danach in Sekunden. Maßgeblich sind Uhr und Zeitzone des Symcon-Servers.

Mit „Vorschau des Jahreswechsels starten“ in der Instanzkonfiguration könnt ihr Silvester vorab ansehen. Die Vorschau läuft eine Minute lang in jeder geöffneten Kachel: 20 Sekunden Zeitraffer ab Silvestervormittag, 15 Sekunden Countdown und 25 Sekunden Neujahr. Danach schaltet die Kachel selbst zurück. Ist der Wechsel zur Weltkarte eingeschaltet, zeigt die Vorschau zuerst diesen Moment in Echtzeit. Es gelten die gespeicherten Einstellungen, der Neujahrszähler muss dafür nicht eingeschaltet sein.

## 8. PHP-Befehle

`void SANTA_Refresh(int $InstanzID)`
Aktualisiert Kachel und Variablen. Wird auch vom Timer verwendet.

`void SANTA_UpdateVariables(int $InstanzID)`
Aktualisiert alle angelegten Statusvariablen. Wird auch vom Timer verwendet.

```php
SANTA_Refresh(12345);
```

## 9. Fehlerbehebung

| Problem | Lösung |
| --- | --- |
| „Keine Position für Zuhause vorhanden“ | In der Kern-Instanz „Location“ einen Standort eintragen oder in der Instanz eine eigene Position wählen. |
| Es schneit nicht | Prüfen, ob am Anzeigegerät Animationen reduziert sind. |
| Das Feuerwerk fehlt | Prüfen, ob „Feuerwerk“ eingeschaltet ist und ob am Anzeigegerät Animationen reduziert sind. |
| Der Neujahrszähler erscheint nicht | Prüfen, ob „Nach Weihnachten Neujahrszähler anzeigen“ eingeschaltet und das Datum bei „Anzeigen ab“ erreicht ist. |
| Statt des eigenen Bildes erscheint die Skyline | Den Hinweis unter der Bildauswahl beachten: Das Bild fehlt, ist größer als 2 MB oder hat ein ungeeignetes Format, z. B. HEIC vom iPhone. |
| Die Vorschau startet nicht | Zuerst die Kachel in der Visualisierung öffnen, dann den Knopf drücken. |
| Die maximierte Kachel zeigt nur eine Liste | Die Karte erscheint dort erst ab Symcon 9.1. |

## 10. Datenquellen und Lizenz

Die Route wurde für dieses Modul erstellt, die Geschenkezahlen sind ausgedacht. Orte und Kartenumrisse stammen von [Natural Earth](https://www.naturalearthdata.com) (gemeinfrei). Das Modul steht unter der [MIT-Lizenz](../LICENSE).
