<?php

declare(strict_types=1);

class SantaTracker extends IPSModuleStrict
{
    private const LOCATION_CONTROL = '{45E97A63-F870-408A-B259-2933F7EABF74}';
    private const STATUS_NO_HOME = 201;
    private const ARRIVAL_ROUTE = 0;
    private const ARRIVAL_DUSK = 1;
    private const ARRIVAL_CUSTOM = 2;
    private const REFRESH_INTERVAL = 6 * 60 * 60 * 1000;

    // Felder im Formular, die nur mit dem Neujahrszähler sichtbar sind
    private const NEW_YEAR_FIELDS = ['NewYearStyle', 'NewYearStart', 'NewYearEnd', 'NewYearFireworks', 'NewYearMapVisit'];

    // Positionen in einem Eintrag der Route
    private const ARRIVAL = 0;
    private const DEPARTURE = 1;
    private const LATITUDE = 2;
    private const LONGITUDE = 3;
    private const CITY = 4;
    private const REGION = 5;

    public function Create(): void
    {
        //Never delete this line!
        parent::Create();

        $this->RegisterPropertyBoolean('UseSystemLocation', true);
        $this->RegisterPropertyString('Location', '{"latitude":0,"longitude":0}');
        $this->RegisterPropertyInteger('ArrivalMode', self::ARRIVAL_ROUTE);
        $this->RegisterPropertyString('CustomArrival', '{"hour":18,"minute":0,"second":0}');
        $this->RegisterPropertyBoolean('ShowSnow', false);
        $this->RegisterPropertyBoolean('CreateVariables', false);
        $this->RegisterPropertyBoolean('NewYear', false);
        $this->RegisterPropertyInteger('NewYearStyle', 0);
        $this->RegisterPropertyInteger('NewYearStart', 26);
        $this->RegisterPropertyInteger('NewYearEnd', 1);
        $this->RegisterPropertyBoolean('NewYearFireworks', true);
        $this->RegisterPropertyBoolean('NewYearMapVisit', false);

        $this->RegisterTimer('Refresh', 0, 'SANTA_Refresh($_IPS[\'TARGET\']);');
        $this->RegisterTimer('Variables', 0, 'SANTA_UpdateVariables($_IPS[\'TARGET\']);');

        // Typ 2 zeigt die Karte auch in der maximierten Kachel, gibt es aber erst ab Symcon 9.1
        $this->SetVisualizationType(version_compare(IPS_GetKernelVersion(), '9.1', '>=') ? 2 : 1);
    }

    public function Migrate(string $JSONData): string
    {
        //Never delete this line!
        parent::Migrate($JSONData);

        $data = json_decode($JSONData);
        $changed = false;
        // Bis 1.0 hatte eine gewählte Position immer Vorrang vor der Location-Instanz
        if (isset($data->configuration->Location) && !isset($data->configuration->UseSystemLocation)) {
            $data->configuration->UseSystemLocation = !self::IsValidLocation(json_decode($data->configuration->Location, true));
            $changed = true;
        }
        // Bis 1.1 gab es statt der Auswahl nur einen Schalter für die eigene Ankunftszeit
        if (isset($data->configuration->UseCustomArrival)) {
            if (!isset($data->configuration->ArrivalMode)) {
                $data->configuration->ArrivalMode = $data->configuration->UseCustomArrival ? self::ARRIVAL_CUSTOM : self::ARRIVAL_ROUTE;
            }
            unset($data->configuration->UseCustomArrival);
            $changed = true;
        }
        return $changed ? json_encode($data, JSON_THROW_ON_ERROR) : '';
    }

    public function GetConfigurationForm(): string
    {
        $form = json_decode(file_get_contents(__DIR__ . '/form.json'), true);
        foreach ($form['elements'] as &$element) {
            if (($element['name'] ?? '') === 'Location') {
                $element['visible'] = !$this->ReadPropertyBoolean('UseSystemLocation');
            } elseif (($element['name'] ?? '') === 'CustomArrival') {
                $element['visible'] = $this->ReadPropertyInteger('ArrivalMode') === self::ARRIVAL_CUSTOM;
            } elseif (in_array($element['name'] ?? '', self::NEW_YEAR_FIELDS, true)) {
                $element['visible'] = $this->ReadPropertyBoolean('NewYear');
            }
        }
        unset($element);
        return json_encode($form, JSON_THROW_ON_ERROR);
    }

    public function RequestAction(string $Ident, mixed $Value): void
    {
        // Außer der Vorschau passt hier alles nur das Formular an, gespeichert wird erst beim Übernehmen
        switch ($Ident) {
            case 'UseSystemLocation':
                $this->UpdateFormField('Location', 'visible', !$Value);
                break;
            case 'ArrivalMode':
                $this->UpdateFormField('CustomArrival', 'visible', $Value === self::ARRIVAL_CUSTOM);
                break;
            case 'NewYear':
                foreach (self::NEW_YEAR_FIELDS as $field) {
                    $this->UpdateFormField($field, 'visible', $Value);
                }
                break;
            case 'NewYearPreview':
                // Läuft nur in den gerade geöffneten Kacheln, die danach selbst zurückschalten
                $this->UpdateVisualizationValue($this->GetPayload(time(), true));
                break;
            default:
                throw new Exception('Invalid Ident');
        }
    }

    public function ApplyChanges(): void
    {
        //Never delete this line!
        parent::ApplyChanges();

        $keep = $this->ReadPropertyBoolean('CreateVariables');
        $this->MaintainVariable('Position', $this->Translate('Location'), VARIABLETYPE_STRING, '', 1, $keep);
        $this->MaintainVariable('Arrival', $this->Translate('Arrival'), VARIABLETYPE_INTEGER, '~UnixTimestamp', 2, $keep);
        $this->MaintainVariable('Distance', $this->Translate('Distance (km)'), VARIABLETYPE_INTEGER, '', 3, $keep);

        // Vor KR_READY ist die Location-Instanz evtl. noch nicht verfügbar
        if (IPS_GetKernelRunlevel() !== KR_READY) {
            $this->RegisterMessage(0, IPS_KERNELSTARTED);
            return;
        }

        $this->UpdateLocationMessages();

        $this->SetTimerInterval('Variables', $keep ? 60 * 1000 : 0);
        $this->SetTimerInterval('Refresh', self::REFRESH_INTERVAL);
        $this->UpdateHome();
    }

    public function MessageSink(int $TimeStamp, int $SenderID, int $Message, array $Data): void
    {
        if ($Message === IPS_KERNELSTARTED) {
            $this->ApplyChanges();
        } elseif ($Message === IM_CHANGESETTINGS && $this->ReadPropertyBoolean('UseSystemLocation')) {
            // Der Standort der Location-Instanz wurde evtl. geändert
            $this->UpdateHome();
        }
    }

    public function GetVisualizationTile(): string
    {
        $html = file_get_contents(__DIR__ . '/module.html');
        return str_replace('"%PAYLOAD%"', $this->GetPayload(time()), $html);
    }

    /** Timer: hält Kachel und Variablen aktuell, z. B. nach dem Jahreswechsel. */
    public function Refresh(): void
    {
        $this->UpdateVariables();
        $this->PushTile();
    }

    public function UpdateVariables(): void
    {
        if (!$this->ReadPropertyBoolean('CreateVariables')) {
            return;
        }
        $now = time();
        $schedule = $this->GetSchedule($now);
        $position = $this->GetPosition($schedule, $now);

        $this->SetValueIfChanged('Position', $position['name']);
        if ($schedule['home'] !== null) {
            $home = $schedule['home'];
            $this->SetValueIfChanged('Arrival', $home['eta']);
            $this->SetValueIfChanged('Distance', (int) round(
                self::Distance($position['latitude'], $position['longitude'], $home['latitude'], $home['longitude'])
            ));
        }
    }

    /** Überwacht die Location-Instanzen nur, wenn deren Standort verwendet wird, und meldet alte Registrierungen ab. */
    private function UpdateLocationMessages(): void
    {
        foreach ($this->GetMessageList() as $senderID => $messages) {
            if (in_array(IM_CHANGESETTINGS, $messages, true)) {
                $this->UnregisterMessage($senderID, IM_CHANGESETTINGS);
            }
        }
        if ($this->ReadPropertyBoolean('UseSystemLocation')) {
            foreach (IPS_GetInstanceListByModuleID(self::LOCATION_CONTROL) as $id) {
                $this->RegisterMessage($id, IM_CHANGESETTINGS);
            }
        }
    }

    private function SetValueIfChanged(string $Ident, mixed $Value): void
    {
        if ($this->GetValue($Ident) !== $Value) {
            $this->SetValue($Ident, $Value);
        }
    }

    private function UpdateHome(): void
    {
        $this->SetStatus($this->GetHome() === null ? self::STATUS_NO_HOME : IS_ACTIVE);
        $this->UpdateVariables();
        $this->PushTile();
    }

    private function PushTile(): void
    {
        $this->UpdateVisualizationValue($this->GetPayload(time()));
    }

    private function GetPayload(int $Now, bool $Preview = false): string
    {
        $schedule = $this->GetSchedule($Now);
        return json_encode([
            'now'      => $Now,
            'timezone' => date_default_timezone_get(),
            'start'    => $schedule['start'],
            'end'      => $schedule['end'],
            'stops'    => $schedule['stops'],
            'home'     => $schedule['home'],
            'snow'     => $this->ReadPropertyBoolean('ShowSnow'),
            // Die Vorschau funktioniert auch, solange der Neujahrszähler ausgeschaltet ist
            'newYear'        => $Preview || $this->ReadPropertyBoolean('NewYear') ? $this->GetNewYear($Now, $schedule['end'], count($schedule['stops'])) : null,
            'newYearEnabled' => $this->ReadPropertyBoolean('NewYear'),
            'preview'        => $Preview
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }

    /** Daten für den Neujahrszähler. Das Umschalten übernimmt die Kachel selbst. */
    private function GetNewYear(int $Now, int $SantaEnd, int $StopCount): array
    {
        // Anfang Januar gilt noch der gerade vergangene Jahreswechsel
        $january = (int) date('n', $Now) === 1;
        $year = (int) date('Y', $Now) + ($january ? 0 : 1);
        $from = mktime(0, 0, 0, 12, $this->ReadPropertyInteger('NewYearStart'), $year - 1);
        if (!$january) {
            // Am 25. Dezember erst übernehmen, wenn Santa wieder am Nordpol ist
            $from = max($from, $SantaEnd);
        }

        $data = json_decode(file_get_contents(__DIR__ . '/libs/newyear.json'), true);
        // Zeitpunkte des Jahreswechsels, gleiche Reihenfolge wie die Stopps der Route
        $times = array_fill(0, $StopCount, null);
        foreach ($data['zones'] as $zone => $indexes) {
            $time = self::GetMidnight($zone, $year);
            foreach ($indexes as $index) {
                $times[$index] = $time;
            }
        }
        $name = $this->GetNameOffset();
        return [
            'year'       => $year,
            'from'       => $from,
            'at'         => mktime(0, 0, 0, 1, 1, $year),
            'to'         => mktime(0, 0, 0, 1, $this->ReadPropertyInteger('NewYearEnd') + 1, $year),
            'style'      => $this->ReadPropertyInteger('NewYearStyle'),
            'fireworks'  => $this->ReadPropertyBoolean('NewYearFireworks'),
            'mapVisit'   => $this->ReadPropertyBoolean('NewYearMapVisit'),
            'times'      => $times,
            'highlights' => $data['highlights'],
            // Orte, die nicht auf der Route liegen: Breite, Länge, Ort, Land, Zeitpunkt
            'places'     => array_map(
                fn (array $place): array => [$place[1], $place[2], $place[3 + $name], $place[4 + $name], self::GetMidnight($place[0], $year)],
                $data['places']
            )
        ];
    }

    /** Beginn des Jahres in einer Zeitzone; null, wenn das System die Zeitzone nicht kennt. */
    private static function GetMidnight(string $Zone, int $Year): ?int
    {
        try {
            return (new DateTimeImmutable($Year . '-01-01 00:00:00', new DateTimeZone($Zone)))->getTimestamp();
        } catch (Exception) {
            return null;
        }
    }

    /**
     * Legt die Route auf den 24. Dezember des laufenden Jahres.
     * Die Zeiten der Stopps sind Sekunden relativ zu "start".
     */
    private function GetSchedule(int $Now): array
    {
        $route = $this->GetRoute();
        $year = (int) date('Y', $Now);
        // "start" sind Sekunden seit Mitternacht (UTC)
        $start = gmmktime(0, 0, $route['start'], 12, 24, $year);

        $home = $this->GetHome();
        if ($home !== null) {
            $eta = $start + self::FindArrival($route['stops'], $home['latitude'], $home['longitude']);
            $wanted = $this->GetWantedArrival($year, $home['latitude'], $home['longitude']);
            if ($wanted !== null) {
                $start += $wanted - $eta;
                $eta = $wanted;
            }
            $home['eta'] = $eta;
        }

        return [
            'start' => $start,
            'end'   => $start + $route['end'],
            'stops' => $route['stops'],
            'home'  => $home
        ];
    }

    /** Gewünschte Ankunftszeit; null, wenn die Zeit der Route gilt. */
    private function GetWantedArrival(int $Year, float $Latitude, float $Longitude): ?int
    {
        switch ($this->ReadPropertyInteger('ArrivalMode')) {
            case self::ARRIVAL_DUSK:
                // Ende der nautischen Dämmerung: Die Sonne steht 12 Grad unter dem Horizont
                $dusk = date_sun_info(mktime(12, 0, 0, 12, 24, $Year), $Latitude, $Longitude)['nautical_twilight_end'];
                // true/false: Die Sonne erreicht diesen Stand an dem Tag nicht (Polargebiete)
                return is_int($dusk) ? $dusk : null;
            case self::ARRIVAL_CUSTOM:
                $time = json_decode($this->ReadPropertyString('CustomArrival'), true);
                // Zeiten vor 12 Uhr meinen die Nacht zum 25. Dezember
                $day = $time['hour'] < 12 ? 25 : 24;
                return mktime($time['hour'], $time['minute'], $time['second'], 12, $day, $Year);
            default:
                return null;
        }
    }

    private function GetPosition(array $Schedule, int $Now): array
    {
        $stops = $Schedule['stops'];
        $elapsed = $Now - $Schedule['start'];
        $first = $stops[0];
        if ($elapsed < 0 || $elapsed >= $Schedule['end'] - $Schedule['start']) {
            return ['name' => $this->Translate('North Pole'), 'latitude' => $first[self::LATITUDE], 'longitude' => $first[self::LONGITUDE]];
        }
        foreach ($stops as $index => $stop) {
            if ($elapsed < $stop[self::DEPARTURE]) {
                $name = $stop[self::CITY] . ', ' . $stop[self::REGION];
                if ($elapsed >= $stop[self::ARRIVAL] || $index === 0) {
                    return ['name' => $name, 'latitude' => $stop[self::LATITUDE], 'longitude' => $stop[self::LONGITUDE]];
                }
                $previous = $stops[$index - 1];
                $fraction = ($elapsed - $previous[self::DEPARTURE]) / ($stop[self::ARRIVAL] - $previous[self::DEPARTURE]);
                [$latitude, $longitude] = self::Interpolate($previous, $stop, $fraction);
                return ['name' => $this->Translate('On the way to') . ' ' . $name, 'latitude' => $latitude, 'longitude' => $longitude];
            }
        }
        // Letzter Stopp erledigt, Rückflug zum Nordpol
        $last = $stops[count($stops) - 1];
        $fraction = ($elapsed - $last[self::DEPARTURE]) / ($Schedule['end'] - $Schedule['start'] - $last[self::DEPARTURE]);
        [$latitude, $longitude] = self::Interpolate($last, $first, $fraction);
        return ['name' => $this->Translate('On the way to') . ' ' . $this->Translate('North Pole'), 'latitude' => $latitude, 'longitude' => $longitude];
    }

    /** Sekunden nach dem Start, zu denen die Flugroute dem Zuhause am nächsten kommt. */
    private static function FindArrival(array $Stops, float $Latitude, float $Longitude): int
    {
        $best = PHP_FLOAT_MAX;
        $arrival = 0;
        for ($i = 1; $i < count($Stops); $i++) {
            $from = $Stops[$i - 1];
            $to = $Stops[$i];
            for ($step = 1; $step <= 20; $step++) {
                [$lat, $lng] = self::Interpolate($from, $to, $step / 20);
                $distance = self::Distance($lat, $lng, $Latitude, $Longitude);
                if ($distance < $best) {
                    $best = $distance;
                    $arrival = (int) round($from[self::DEPARTURE] + ($to[self::ARRIVAL] - $from[self::DEPARTURE]) * $step / 20);
                }
            }
        }
        return $arrival;
    }

    /** Punkt auf dem Großkreis zwischen zwei Stopps. */
    private static function Interpolate(array $From, array $To, float $Fraction): array
    {
        $a = self::ToVector($From[self::LATITUDE], $From[self::LONGITUDE]);
        $b = self::ToVector($To[self::LATITUDE], $To[self::LONGITUDE]);
        $angle = acos(max(-1.0, min(1.0, $a[0] * $b[0] + $a[1] * $b[1] + $a[2] * $b[2])));
        if ($angle < 1e-6) {
            return [$To[self::LATITUDE], $To[self::LONGITUDE]];
        }
        $wa = sin((1 - $Fraction) * $angle) / sin($angle);
        $wb = sin($Fraction * $angle) / sin($angle);
        $x = $wa * $a[0] + $wb * $b[0];
        $y = $wa * $a[1] + $wb * $b[1];
        $z = $wa * $a[2] + $wb * $b[2];
        return [rad2deg(atan2($z, hypot($x, $y))), rad2deg(atan2($y, $x))];
    }

    private static function ToVector(float $Latitude, float $Longitude): array
    {
        $lat = deg2rad($Latitude);
        $lng = deg2rad($Longitude);
        return [cos($lat) * cos($lng), cos($lat) * sin($lng), sin($lat)];
    }

    private static function Distance(float $Lat1, float $Lng1, float $Lat2, float $Lng2): float
    {
        $h = sin(deg2rad($Lat2 - $Lat1) / 2) ** 2
            + cos(deg2rad($Lat1)) * cos(deg2rad($Lat2)) * sin(deg2rad($Lng2 - $Lng1) / 2) ** 2;
        return 6371 * 2 * asin(min(1.0, sqrt($h)));
    }

    private function GetHome(): ?array
    {
        if (!$this->ReadPropertyBoolean('UseSystemLocation')) {
            $location = json_decode($this->ReadPropertyString('Location'), true);
        } else {
            // Die Location-Instanz wird nur gelesen, nie verändert. Der Benutzer steuert das mit "UseSystemLocation".
            $location = null;
            foreach (IPS_GetInstanceListByModuleID(self::LOCATION_CONTROL) as $id) {
                $configuration = json_decode(IPS_GetConfiguration($id), true);
                $location = json_decode((string) ($configuration['Location'] ?? ''), true);
                break;
            }
        }
        if (!self::IsValidLocation($location)) {
            return null;
        }
        return ['latitude' => (float) $location['latitude'], 'longitude' => (float) $location['longitude']];
    }

    private static function IsValidLocation(mixed $Location): bool
    {
        return is_array($Location)
            && isset($Location['latitude'], $Location['longitude'])
            && ($Location['latitude'] != 0 || $Location['longitude'] != 0);
    }

    /** Lädt die mitgelieferte Route mit den Ortsnamen in der Sprache des Systems. */
    private function GetRoute(): array
    {
        $route = json_decode(file_get_contents(__DIR__ . '/libs/route.json'), true);
        // In der Datei: Ankunft, Abflug, Breite, Länge, Ort und Land (en), Ort und Land (de), Geschenke
        $name = 4 + $this->GetNameOffset();
        $route['stops'] = array_map(
            fn (array $stop): array => [$stop[0], $stop[1], $stop[2], $stop[3], $stop[$name], $stop[$name + 1], $stop[8]],
            $route['stops']
        );
        return $route;
    }

    /** Abstand der Ortsnamen in der Sprache des Systems zu den englischen. */
    private function GetNameOffset(): int
    {
        return str_starts_with(strtolower(IPS_GetSystemLanguage()), 'de') ? 2 : 0;
    }
}
