# Dart- und Volleyball-Patch für den LMO

Dieser Patch erweitert den LMO (lmo_php8) um zwei Sportarten:

* **Volleyball** – Satzergebnisse, Satz- und Ballpunkte, Tabellen mit Satzquotient und Ballquotient
* **Dart** – Legs, Spielabsage/-abbruch/-verlegung und Entscheidungsspiele

**Voraussetzung:** [LMO](https://github.com/henshingly/lmo_php8) **ab Version 4.2.0**. Die Dateien des Patches basieren auf diesem Stand. Sie enthalten auch die Anbindungen (Hooks) für die Addons Teamvergleich, ICS-Kalender und Vereinsplan, die im Kern enthalten sind.

Die Dateien enthalten auch die Anpassungen des LMO für die responsive Ausgabe (Smartphone und Tablet). Die zugehörigen Styles liegen in `template/style.css` des LMO, dieser Patch ändert sie nicht.

**PHP:** wie der LMO (PHP 8.2 oder neuer, Erweiterungen `mbstring`, `session`, `json`), der Patch braucht keine weiteren Erweiterungen.

Der Patch besteht aus **ersetzten LMO-Dateien**. Er wird nach dem Entpacken über die vorhandenen Dateien des LMO kopiert.

## Installation

1. Sichere vorher dein LMO-Verzeichnis (mindestens die gleichnamigen Dateien).
2. Kopiere den Inhalt des Ordners `lmo/` in dein LMO-Hauptverzeichnis und überschreibe die vorhandenen Dateien. Dazu gehören auch die Ordner `lang/` und `lang/dart/`.
3. Lege eine neue Liga an. Dort steht der **Liga-Typ** zur Auswahl (*Volleyball*, *Dart*, …), im Admin-Bereich unter *Neu* und später unter *Grundeinstellungen*.

Da der LMO alle Daten in Dateien (`*.l98`) speichert, müssen vorhandene Ligadateien nicht angepasst werden. Sie funktionieren mit dem Patch unverändert weiter. Beim Speichern einer Liga schreibt der Patch lediglich die optionalen Einträge `LigaType` und `VBWinSets` in die Datei (siehe Abschnitt „Volleyball“).

### Enthaltene Dateien

| Gruppe | Dateien |
|---|---|
| Admin | `lmo-adminbasic.php`, `lmo-adminedit.php`, `lmo-adminnew.php`, `lmo-admintab.php` |
| Berechnung | `lmo-calcgraph.php`, `lmo-calctable.php`, `lmo-calctable1.php`, `lmo-functions.php`, `lmo-functionsvb.php` (neu, Volleyball-Funktionen) |
| Dateien lesen/schreiben | `lmo-openfile.php`, `lmo-savefile.php`, `lmo-savehtml.php`, `lmo-savehtml1.php` |
| Anzeige | `lmo-showkoresults.php`, `lmo-showmain2.php`, `lmo-showprogram.php`, `lmo-showrestab.php`, `lmo-showresults.php`, `lmo-showstats.php`, `lmo-showtable.php` |
| Sprachen | `lang/lang-<Sprache>.txt` (Volleyball-Texte, Nummern 2000 ff.), `lang/dart/lang-<Sprache>.txt` (Dart-Texte) in allen 14 LMO-Sprachen |

**Wichtig:** Da der Patch 19 Kerndateien ersetzt, überschreibt er auch Änderungen, die in diesen Dateien später am LMO vorgenommen werden. Nach einem LMO-Update muss der Patch deshalb erneut aufgespielt oder abgeglichen werden.

## Volleyball

Eine Liga ist eine Volleyball-Liga, wenn der **Liga-Typ „Volleyball“** gewählt ist oder der Liganame das Wort „Volleyball“ enthält. Beides ist gleichwertig, die Groß- und Kleinschreibung spielt keine Rolle. Ältere Ligadateien ohne Liga-Typ werden also weiter über den Namen erkannt, und in den Grundeinstellungen ist dann „Volleyball“ vorausgewählt.

### Gewinnsätze

Bei Liga-Typ „Volleyball“ gibt es in den Grundeinstellungen die Einstellung **Gewinnsätze** (3 oder 2). Standard sind **3 Gewinnsätze** (Spiele bis 3:0, 3:1, 3:2). Bei **2 Gewinnsätzen** (Spiele bis 2:0 oder 2:1) heißen die Spalten der vollständigen Tabelle 2:0, 2:1, 1:2 und 0:2. Die Einstellung wird in der Ligadatei als `VBWinSets=2` gespeichert, bei 3 Gewinnsätzen steht nichts in der Datei. Ältere Ligen haben deshalb automatisch 3 Gewinnsätze.

### Ergebnisse eingeben

Es wird im LMO-Ergebnisfeld der **Satzstand** eingetragen (z. B. `3:1`), in das Notizfeld die einzelnen Sätze:

```
(25:23,25:18,27:25)
```

Aus den Sätzen berechnet der Patch Satz- und Ballpunkte automatisch. Trenne die Sätze mit Komma oder Semikolon. Die Summe der Ballpunkte kann auch von Hand eingetragen werden; dann müssen die Satzpunkte ebenfalls eingegeben werden.

### Tabellendarstellung

Die Darstellung wird über einen Zusatz im Liganamen gewählt:

| Name der Liga | Darstellung |
|---|---|
| `Volleyball Saison XY -X` | vollständig: 3:0 … 0:3 mit allen Ergebnisklassen |
| `Volleyball Saison XY -M` | mittel: Punkte 3P … 0P |
| `Volleyball Saison XY` | kurz: Punkte 3P … 0P, weniger Spalten |
| `Volleyball Saison XY -O` | alte Sortierung mit Differenz statt Quotient |

Das Wort im Namen kann über die Sprachdatei (Nummer 2000) angepasst werden. Standardmäßig lautet es „Volleyball“. Die Zusätze `-O`, `-S`, `-X` und `-M` zählen nur als eigenes Wort am Ende des Namens oder vor einem Leerzeichen (Groß- und Kleinschreibung egal) und werden aus dem angezeigten Titel entfernt. `-S` hat keine Funktion mehr, wird aber ebenfalls entfernt.

### Punkte

Die Punkte pro Sieg/Niederlage stellst du wie gewohnt in den Grundeinstellungen ein (Spielsystem). Die alte Berechnung (2 Punkte für den Sieger) erhältst du, wenn du dort die Punkte für den Sieg von 3 auf 2 änderst.

## Dart

Beim **Liga-Typ „Dart“** stehen zusätzlich bereit:

* Eingabe der **gewonnenen Legs** für Heim und Gast (0 bis 9999)
* **Spielabsage, Spielabbruch und Spielverlegung** mit passender Anzeige im Spielplan
* **Entscheidungsspiel** bzw. **Grüner-Tisch-Entscheidung** nach dem Spielende (Kennzeichnung „n.E.“)

Die Texte stehen in `lang/dart/lang-<Sprache>.txt`.

## Hinweise zur Entwicklung

* Der Patch ist für den aktuellen **lmo_php8** gedacht und mit PHP 8.3 getestet: Tabelle, Ergebnisse, Spielplan, Kreuztabelle, Fieberkurven und Statistik, im Admin-Bereich Öffnen, Ergebnisse, Tabelle, Mannschaften, Grundeinstellungen und Speichern.
* Der Code ist nach PSR-12 formatiert und verwendet Unix-Zeilenenden (LF).
* Das optionale **ICS-Kalender-Addon** ([henshingly/ics-calendar](https://github.com/henshingly/ics-calendar)) ist mit eingebaut: Die Dateien `lmo-openfile.php`, `lmo-savefile.php`, `lmo-adminbasic.php`, `lmo-adminnew.php` und `lmo-showtable.php` enthalten die gleichen Anbindungen wie der aktuelle LMO. Sie sind nur aktiv, wenn `addon/ics/lmo-ics.php` vorhanden ist.

## Herkunft und Lizenz

* Volleyball-Patch: ursprünglich gesponsert vom [Berliner VV](https://berliner-vv.de/), weiterentwickelt von Henshingly.
* Dart-Patch: Portierung des Dart-Hacks auf den aktuellen LMO.
* Lizenz: GNU General Public License (wie der LMO).
