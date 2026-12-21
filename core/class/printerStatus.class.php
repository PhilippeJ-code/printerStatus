<?php

/* This file is part of Jeedom.
 *
 * Jeedom is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Jeedom is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Jeedom. If not, see <http://www.gnu.org/licenses/>.
 */

require_once __DIR__ . '/../../../../core/php/core.inc.php';

class printerStatus extends eqLogic
{
    /**
     * Correspondance entre les noms JSON (import/export) et les clés de configuration de l'équipement.
     */
    private const OID_MAP = array(
        'oidSystemName'       => 'oid_system_name',
        'oidModel'            => 'oid_model',
        'oidSerial'           => 'oid_serial',
        'oidHote'             => 'oid_hote',
        'oidNoir'             => 'oid_noir',
        'oidJaune'            => 'oid_jaune',
        'oidMagenta'          => 'oid_magenta',
        'oidCyan'             => 'oid_cyan',
        'oidNoirMax'          => 'oid_noir_max',
        'oidJauneMax'         => 'oid_jaune_max',
        'oidMagentaMax'       => 'oid_magenta_max',
        'oidCyanMax'          => 'oid_cyan_max',
        'oidPagesCouleur'     => 'oid_pages_couleur',
        'oidPagesMonochrome'  => 'oid_pages_monochrome',
        'oidPagesTotal'       => 'oid_pages_total',
        'oidRefNoir'          => 'oid_ref_noir',
        'oidRefJaune'         => 'oid_ref_jaune',
        'oidRefMagenta'       => 'oid_ref_magenta',
        'oidRefCyan'          => 'oid_ref_cyan',
        'oidBacPolyvalent'    => 'oid_bac_polyvalent',
        'oidBacCassette1'     => 'oid_bac_cassette_1',
        'oidBacCassette1Max'  => 'oid_bac_cassette_1_max',
        'oidState'            => 'oid_state',
        'oidTimeTicks'        => 'oid_timeticks',
    );

    /**
     * Définition centralisée des commandes de l'équipement.
     */
    private const CMD_DEFINITIONS = array(
        'refresh'           => array('name' => 'Rafraichir', 'type' => 'action', 'subType' => 'other'),
        'system_name'       => array('name' => 'Nom système', 'type' => 'info', 'subType' => 'string'),
        'model'             => array('name' => 'Modèle', 'type' => 'info', 'subType' => 'string'),
        'serial'            => array('name' => 'Numéro de série', 'type' => 'info', 'subType' => 'string'),
        'hote'              => array('name' => 'Nom hôte', 'type' => 'info', 'subType' => 'string'),
        'noir'              => array('name' => 'Toner noir', 'type' => 'info', 'subType' => 'numeric', 'unit' => '%', 'min' => 0, 'max' => 100),
        'jaune'             => array('name' => 'Toner jaune', 'type' => 'info', 'subType' => 'numeric', 'unit' => '%', 'min' => 0, 'max' => 100),
        'magenta'           => array('name' => 'Toner magenta', 'type' => 'info', 'subType' => 'numeric', 'unit' => '%', 'min' => 0, 'max' => 100),
        'cyan'              => array('name' => 'Toner cyan', 'type' => 'info', 'subType' => 'numeric', 'unit' => '%', 'min' => 0, 'max' => 100),
        'pages_couleur'     => array('name' => 'Nombre pages couleur', 'type' => 'info', 'subType' => 'numeric', 'min' => 0),
        'pages_monochrome'  => array('name' => 'Nombre pages monochrome', 'type' => 'info', 'subType' => 'numeric', 'min' => 0),
        'pages_total'       => array('name' => 'Nombre pages total', 'type' => 'info', 'subType' => 'numeric', 'min' => 0),
        'ref_noir'          => array('name' => 'Référence toner noir', 'type' => 'info', 'subType' => 'string'),
        'ref_jaune'         => array('name' => 'Référence toner jaune', 'type' => 'info', 'subType' => 'string'),
        'ref_magenta'       => array('name' => 'Référence toner magenta', 'type' => 'info', 'subType' => 'string'),
        'ref_cyan'          => array('name' => 'Référence toner cyan', 'type' => 'info', 'subType' => 'string'),
        'bac_polyvalent'    => array('name' => 'Niveau bac polyvalent', 'type' => 'info', 'subType' => 'numeric', 'min' => 0),
        'bac_cassette1'     => array('name' => 'Niveau bac cassette 1', 'type' => 'info', 'subType' => 'numeric', 'unit' => '%', 'min' => 0, 'max' => 100),
        'state'             => array('name' => 'Etat', 'type' => 'info', 'subType' => 'string'),
        'activity_duration' => array('name' => 'Temps activité', 'type' => 'info', 'subType' => 'string'),
    );

    /**
     * Correspondance entre les commandes et les placeholders du widget.
     */
    private const WIDGET_CMD_MAP = array(
        'system_name'       => array('val' => '#systemName#', 'id' => '#idSystemName#'),
        'model'             => array('val' => '#model#', 'id' => '#idModel#'),
        'serial'            => array('val' => '#serial#', 'id' => '#idSerial#'),
        'hote'              => array('val' => '#hote#', 'id' => '#idHote#'),
        'noir'              => array('val' => '#noir#', 'id' => '#idNoir#'),
        'jaune'             => array('val' => '#jaune#', 'id' => '#idJaune#'),
        'magenta'           => array('val' => '#magenta#', 'id' => '#idMagenta#'),
        'cyan'              => array('val' => '#cyan#', 'id' => '#idCyan#'),
        'pages_couleur'     => array('val' => '#pagesCouleur#', 'id' => '#idPagesCouleur#'),
        'pages_monochrome'  => array('val' => '#pagesMonochrome#', 'id' => '#idPagesMonochrome#'),
        'pages_total'       => array('val' => '#pagesTotal#', 'id' => '#idPagesTotal#'),
        'ref_noir'          => array('val' => '#refNoir#', 'id' => '#idRefNoir#'),
        'ref_jaune'         => array('val' => '#refJaune#', 'id' => '#idRefJaune#'),
        'ref_magenta'       => array('val' => '#refMagenta#', 'id' => '#idRefMagenta#'),
        'ref_cyan'          => array('val' => '#refCyan#', 'id' => '#idRefCyan#'),
        'bac_polyvalent'    => array('val' => '#bacPolyvalent#', 'id' => '#idBacPolyvalent#'),
        'bac_cassette1'     => array('val' => '#bacCassette1#', 'id' => '#idBacCassette1#'),
        'state'             => array('val' => '#etat#', 'id' => '#idEtat#'),
        'activity_duration' => array('val' => '#tempsActivite#', 'id' => '#idTempsActivite#'),
    );

    /**
     * Statut des dépendances.
     */
    public static function dependancy_info()
    {
        $return = array();
        $return['log'] = log::getPathToLog(__CLASS__ . '_dep');
        $return['progress_file'] = jeedom::getTmpFolder(__CLASS__) . '/dependance';
        if (extension_loaded('snmp')) {
            $return['state'] = 'ok';
        } elseif (file_exists($return['progress_file'])) {
            $return['state'] = 'in_progress';
        } else {
            $return['state'] = 'nok';
        }
        return $return;
    }

    /**
     * Installation des dépendances.
     */
    public static function dependancy_install()
    {
        log::remove(__CLASS__ . '_dep');
        return array(
            'script' => __DIR__ . '/../../resources/install_#stype#.sh ' . jeedom::getTmpFolder(__CLASS__) . '/dependance',
            'log'    => log::getPathToLog(__CLASS__ . '_dep'),
        );
    }

    /**
     * Valide et résout en toute sécurité le chemin d'un fichier de profil imprimante dans data/.
     */
    private static function getPrinterJsonPath($nomImprimante, $mustExist = false)
    {
        $nomImprimante = trim((string)$nomImprimante);
        if ($nomImprimante === '') {
            throw new Exception(__('Le nom de l\'imprimante ne peut pas être vide.', __FILE__));
        }
        if (
            basename($nomImprimante) !== $nomImprimante
            || strpos($nomImprimante, '..') !== false
            || !preg_match('/^[a-zA-Z0-9 _.-]+$/', $nomImprimante)
        ) {
            throw new Exception(__('Nom d\'imprimante invalide (caractères autorisés : lettres, chiffres, espaces, _, -, .).', __FILE__));
        }

        $dataDir = realpath(__DIR__ . '/../../data');
        if ($dataDir === false) {
            throw new Exception(__('Répertoire data introuvable.', __FILE__));
        }

        $jsonFile = $dataDir . DIRECTORY_SEPARATOR . $nomImprimante . '.json';
        if ($mustExist) {
            $resolved = realpath($jsonFile);
            if ($resolved === false || strpos($resolved, $dataDir . DIRECTORY_SEPARATOR) !== 0) {
                throw new Exception(__('Fichier de profil imprimante introuvable : ', __FILE__) . $nomImprimante);
            }
            return $resolved;
        }

        return $jsonFile;
    }

    /**
     * Valide une adresse IP ou un nom d'hôte réseau.
     */
    private static function isValidHost($host)
    {
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return true;
        }
        return preg_match('/^(?=.{1,253}$)(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)*[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?$/', $host) === 1;
    }

    /**
     * Importe un profil OID JSON dans l'équipement.
     */
    public function importer($nomImprimante)
    {
        $jsonFile = self::getPrinterJsonPath($nomImprimante, true);
        $string = file_get_contents($jsonFile);
        if ($string === false) {
            throw new Exception(__('Impossible de lire le fichier de profil.', __FILE__));
        }

        $array = json_decode($string, true);
        if (!is_array($array)) {
            throw new Exception(__('Le fichier de profil JSON est invalide.', __FILE__));
        }

        $imported = array();
        foreach ($array as $entry) {
            if (!is_array($entry) || !isset($entry['nom']) || !array_key_exists('valeur', $entry)) {
                continue;
            }
            $nom = $entry['nom'];
            if (isset(self::OID_MAP[$nom])) {
                $configKey = self::OID_MAP[$nom];
                $value = trim((string)$entry['valeur']);
                $this->setConfiguration($configKey, $value);
                $imported[$configKey] = $value;
            }
        }

        $this->save();

        return $imported;
    }

    /**
     * Exporte les OIDs de l'équipement dans un fichier JSON du répertoire data/.
     */
    public function exporter($nomImprimante)
    {
        $nomImprimante = trim((string)$nomImprimante);
        $jsonFile = self::getPrinterJsonPath($nomImprimante, false);

        $array = array();
        foreach (self::OID_MAP as $jsonName => $configKey) {
            $array[] = array(
                'nom'    => $jsonName,
                'valeur' => trim((string)$this->getConfiguration($configKey, '')),
            );
        }

        $json = json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents($jsonFile, $json) === false) {
            throw new Exception(__('Impossible d\'enregistrer le fichier de profil.', __FILE__));
        }

        return array('nomImprimante' => $nomImprimante);
    }

    /**
     * Interroge un ensemble d'OIDs en lot puis retombe en requêtes unitaires si un OID échoue.
     */
    private function snmpFetchMultiple(SNMP $session, array $oids)
    {
        $results = array();
        $uniqueOids = array();
        foreach ($oids as $oid) {
            $oid = trim((string)$oid);
            if ($oid === '') {
                continue;
            }
            $normalized = ltrim($oid, '.');
            if (!isset($uniqueOids[$normalized])) {
                $uniqueOids[$normalized] = $oid;
            }
        }

        if (empty($uniqueOids)) {
            return $results;
        }

        try {
            $raw = $session->get(array_values($uniqueOids));
            if (is_array($raw)) {
                foreach ($raw as $key => $val) {
                    $results[ltrim((string)$key, '.')] = $val;
                }
                return $results;
            }
        } catch (SNMPException $e) {
            log::add(__CLASS__, 'debug', 'Requête SNMP groupée échouée (' . $e->getMessage() . '), bascule en requêtes unitaires.');
        }

        foreach ($uniqueOids as $normalized => $oid) {
            try {
                $val = $session->get($oid);
                if ($val !== false) {
                    $results[$normalized] = $val;
                }
            } catch (SNMPException $e) {
                log::add(__CLASS__, 'debug', 'OID ' . $oid . ' inaccessible : ' . $e->getMessage());
            }
        }

        return $results;
    }

    /**
     * Récupère une valeur SNMP préchargée pour un OID donné (ou false si absent).
     */
    private static function getSnmpValue(array $snmpValues, $oid)
    {
        $oid = ltrim(trim((string)$oid), '.');
        if ($oid === '' || !array_key_exists($oid, $snmpValues)) {
            return false;
        }
        return $snmpValues[$oid];
    }

    /**
     * Formate une valeur Timeticks SNMP (centièmes de seconde) en durée lisible.
     */
    private static function formatTimeTicks($rawValue)
    {
        $centiseconds = null;
        if (is_numeric($rawValue)) {
            $centiseconds = intval($rawValue);
        } elseif (preg_match('/\((\d+)\)/', (string)$rawValue, $matches)) {
            $centiseconds = intval($matches[1]);
        }

        if ($centiseconds === null || $centiseconds < 0) {
            return null;
        }

        $durationInSeconds = intval(floor($centiseconds / 100));
        if ($durationInSeconds === 0) {
            return '0 s';
        }

        $days = intval(floor($durationInSeconds / 86400));
        $durationInSeconds -= $days * 86400;
        $hours = intval(floor($durationInSeconds / 3600));
        $durationInSeconds -= $hours * 3600;
        $minutes = intval(floor($durationInSeconds / 60));
        $seconds = $durationInSeconds - $minutes * 60;

        $parts = array();
        if ($days > 0) {
            $parts[] = $days . ' j';
        }
        if ($hours > 0) {
            $parts[] = $hours . ' h';
        }
        if ($minutes > 0) {
            $parts[] = $minutes . ' m';
        }
        if ($seconds > 0) {
            $parts[] = $seconds . ' s';
        }

        return implode(' ', $parts);
    }

    /**
     * Rafraîchit toutes les informations de l'imprimante via SNMP.
     */
    public function rafraichir()
    {
        $adresseIp = trim((string)$this->getConfiguration('adresse_ip', ''));
        if ($adresseIp === '') {
            return;
        }

        if (!self::isValidHost($adresseIp)) {
            log::add(__CLASS__, 'error', __('Adresse IP ou nom d\'hôte invalide : ', __FILE__) . $adresseIp);
            return;
        }

        if (!extension_loaded('snmp') || !class_exists('SNMP')) {
            log::add(__CLASS__, 'error', __('Extension PHP SNMP non installée ou non chargée.', __FILE__));
            return;
        }

        $checkPing = intval($this->getConfiguration('check_ping', 1)) === 1;
        if ($checkPing) {
            $pingOutput = array();
            $pingReturn = 1;
            exec('/bin/ping -c 1 -W 2 ' . escapeshellarg($adresseIp) . ' 2>&1', $pingOutput, $pingReturn);
            if ($pingReturn !== 0) {
                $this->checkAndUpdateCmd('state', __('Hors ligne', __FILE__));
                return;
            }
        }

        $oids = array();
        foreach (self::OID_MAP as $configKey) {
            $oids[$configKey] = trim((string)$this->getConfiguration($configKey, ''));
        }

        $community = trim((string)$this->getConfiguration('snmp_community', 'public'));
        if ($community === '') {
            $community = 'public';
        }
        $snmpVersionConfig = (string)$this->getConfiguration('snmp_version', '1');
        $snmpVersion = ($snmpVersionConfig === '2c') ? SNMP::VERSION_2C : SNMP::VERSION_1;
        $timeoutMs = intval($this->getConfiguration('snmp_timeout', 1000));
        if ($timeoutMs < 100) {
            $timeoutMs = 1000;
        }

        $snmpHost = (filter_var($adresseIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false)
            ? '[' . $adresseIp . ']'
            : $adresseIp;

        $session = null;
        try {
            $session = new SNMP($snmpVersion, $snmpHost, $community, $timeoutMs * 1000, 1);
            $session->valueretrieval = SNMP_VALUE_PLAIN;
            $session->oid_output_format = SNMP_OID_OUTPUT_NUMERIC;
            $session->exceptions_enabled = SNMP::ERRNO_ANY;

            $hasConfiguredOid = count(array_filter($oids, function ($v) {
                return $v !== '';
            })) > 0;
            if (!$checkPing && !$hasConfiguredOid) {
                return;
            }

            $snmpValues = $this->snmpFetchMultiple($session, array_values($oids));

            // Si le ping est désactivé et qu'aucun OID configuré ne répond, l'imprimante est considérée hors ligne
            if (!$checkPing && $hasConfiguredOid && empty($snmpValues)) {
                $this->checkAndUpdateCmd('state', __('Hors ligne', __FILE__));
                return;
            }

            // Informations textuelles simples
            $stringFields = array(
                'system_name' => 'oid_system_name',
                'model'       => 'oid_model',
                'serial'      => 'oid_serial',
                'hote'        => 'oid_hote',
                'ref_noir'    => 'oid_ref_noir',
                'ref_jaune'   => 'oid_ref_jaune',
                'ref_magenta' => 'oid_ref_magenta',
                'ref_cyan'    => 'oid_ref_cyan',
            );
            foreach ($stringFields as $cmdLogicalId => $oidKey) {
                if ($oids[$oidKey] !== '') {
                    $val = self::getSnmpValue($snmpValues, $oids[$oidKey]);
                    if ($val !== false) {
                        $this->checkAndUpdateCmd($cmdLogicalId, trim((string)$val));
                    }
                } else {
                    $this->checkAndUpdateCmd($cmdLogicalId, '');
                }
            }

            // Niveaux de toners / cartouches (%)
            $tonerFields = array(
                'noir'    => array('level' => 'oid_noir', 'max' => 'oid_noir_max'),
                'jaune'   => array('level' => 'oid_jaune', 'max' => 'oid_jaune_max'),
                'magenta' => array('level' => 'oid_magenta', 'max' => 'oid_magenta_max'),
                'cyan'    => array('level' => 'oid_cyan', 'max' => 'oid_cyan_max'),
            );
            foreach ($tonerFields as $cmdLogicalId => $keys) {
                $oidLevel = $oids[$keys['level']];
                $oidMax = $oids[$keys['max']];
                if ($oidLevel === '') {
                    $this->checkAndUpdateCmd($cmdLogicalId, '');
                    continue;
                }
                $levelRaw = self::getSnmpValue($snmpValues, $oidLevel);
                if ($levelRaw === false || !is_numeric($levelRaw)) {
                    continue;
                }
                $levelInt = intval($levelRaw);
                if ($levelInt < 0) {
                    continue;
                }
                if ($oidMax !== '') {
                    $maxRaw = self::getSnmpValue($snmpValues, $oidMax);
                    if ($maxRaw === false || !is_numeric($maxRaw) || intval($maxRaw) <= 0) {
                        continue;
                    }
                    $percent = intval(round(($levelInt * 100) / intval($maxRaw)));
                } else {
                    $percent = $levelInt;
                }
                $percent = max(0, min(100, $percent));
                $this->checkAndUpdateCmd($cmdLogicalId, $percent);
            }

            // Compteurs de pages
            $pagesCouleur = null;
            if ($oids['oid_pages_couleur'] !== '') {
                $val = self::getSnmpValue($snmpValues, $oids['oid_pages_couleur']);
                if ($val !== false && is_numeric($val)) {
                    $pagesCouleur = intval($val);
                    $this->checkAndUpdateCmd('pages_couleur', $pagesCouleur);
                }
            } else {
                $pagesCouleur = 0;
                $this->checkAndUpdateCmd('pages_couleur', 0);
            }

            $pagesTotal = null;
            if ($oids['oid_pages_total'] !== '') {
                $val = self::getSnmpValue($snmpValues, $oids['oid_pages_total']);
                if ($val !== false && is_numeric($val)) {
                    $pagesTotal = intval($val);
                    $this->checkAndUpdateCmd('pages_total', $pagesTotal);
                }
            } else {
                $pagesTotal = 0;
                $this->checkAndUpdateCmd('pages_total', 0);
            }

            if ($oids['oid_pages_monochrome'] !== '') {
                $val = self::getSnmpValue($snmpValues, $oids['oid_pages_monochrome']);
                if ($val !== false && is_numeric($val)) {
                    $this->checkAndUpdateCmd('pages_monochrome', intval($val));
                }
            } elseif ($oids['oid_pages_total'] !== '' && $pagesTotal !== null && $pagesCouleur !== null) {
                $this->checkAndUpdateCmd('pages_monochrome', max(0, $pagesTotal - $pagesCouleur));
            } else {
                $this->checkAndUpdateCmd('pages_monochrome', 0);
            }

            // Bac polyvalent
            if ($oids['oid_bac_polyvalent'] !== '') {
                $val = self::getSnmpValue($snmpValues, $oids['oid_bac_polyvalent']);
                if ($val !== false && is_numeric($val)) {
                    $this->checkAndUpdateCmd('bac_polyvalent', intval($val));
                }
            } else {
                $this->checkAndUpdateCmd('bac_polyvalent', '');
            }

            // Bac cassette 1 (%)
            if ($oids['oid_bac_cassette_1'] !== '') {
                $val = self::getSnmpValue($snmpValues, $oids['oid_bac_cassette_1']);
                if ($val !== false && is_numeric($val) && intval($val) >= 0) {
                    $casLevel = intval($val);
                    if ($oids['oid_bac_cassette_1_max'] !== '') {
                        $maxRaw = self::getSnmpValue($snmpValues, $oids['oid_bac_cassette_1_max']);
                        if ($maxRaw !== false && is_numeric($maxRaw) && intval($maxRaw) > 0) {
                            $casPercent = max(0, min(100, intval(round(($casLevel * 100) / intval($maxRaw)))));
                            $this->checkAndUpdateCmd('bac_cassette1', $casPercent);
                        }
                    } else {
                        $this->checkAndUpdateCmd('bac_cassette1', max(0, min(100, $casLevel)));
                    }
                }
            } else {
                $this->checkAndUpdateCmd('bac_cassette1', '');
            }

            // État de l'imprimante (un seul événement)
            $stateUpdated = false;
            if ($oids['oid_state'] !== '') {
                $stateVal = self::getSnmpValue($snmpValues, $oids['oid_state']);
                if ($stateVal !== false && trim((string)$stateVal) !== '') {
                    $this->checkAndUpdateCmd('state', trim((string)$stateVal));
                    $stateUpdated = true;
                }
            }
            if (!$stateUpdated) {
                $this->checkAndUpdateCmd('state', __('En ligne', __FILE__));
            }

            // Temps d'activité (Timeticks)
            if ($oids['oid_timeticks'] !== '') {
                $ticksRaw = self::getSnmpValue($snmpValues, $oids['oid_timeticks']);
                if ($ticksRaw !== false) {
                    $duration = self::formatTimeTicks($ticksRaw);
                    if ($duration !== null) {
                        $this->checkAndUpdateCmd('activity_duration', $duration);
                    }
                }
            } else {
                $this->checkAndUpdateCmd('activity_duration', '');
            }
        } catch (Throwable $t) {
            log::add(__CLASS__, 'error', $t->getMessage());
        } finally {
            if ($session instanceof SNMP) {
                @$session->close();
            }
        }
    }

    public static function periodique()
    {
        foreach (self::byType(__CLASS__) as $printerStatus) {
            if ($printerStatus->getIsEnable() == 1) {
                $cmd = $printerStatus->getCmd(null, 'refresh');
                if (!is_object($cmd)) {
                    continue;
                }
                $cmd->execCmd();
            }
        }
    }

    public static function cron()
    {
        self::periodique();
    }

    public static function cron5()
    {
        self::periodique();
    }

    public static function cron10()
    {
        self::periodique();
    }

    public static function cron15()
    {
        self::periodique();
    }

    public static function cron30()
    {
        self::periodique();
    }

    public static function cronHourly()
    {
        self::periodique();
    }

    public static function cronDaily()
    {
        self::periodique();
    }

    public function preSave()
    {
        $adresseIp = trim((string)$this->getConfiguration('adresse_ip', ''));
        $this->setConfiguration('adresse_ip', $adresseIp);
    }

    public function postSave()
    {
        foreach (self::CMD_DEFINITIONS as $logicalId => $def) {
            $cmd = $this->getCmd(null, $logicalId);
            $isNew = !is_object($cmd);
            if ($isNew) {
                $cmd = new printerStatusCmd();
                $cmd->setName(__($def['name'], __FILE__));
                if ($def['type'] === 'info') {
                    $cmd->setIsVisible(1);
                    $cmd->setIsHistorized(0);
                }
            }
            $cmd->setEqLogic_id($this->getId());
            $cmd->setLogicalId($logicalId);
            $cmd->setType($def['type']);
            $cmd->setSubType($def['subType']);
            if ($isNew) {
                if (isset($def['unit'])) {
                    $cmd->setUnite($def['unit']);
                }
                if (isset($def['min'])) {
                    $cmd->setConfiguration('minValue', $def['min']);
                }
                if (isset($def['max'])) {
                    $cmd->setConfiguration('maxValue', $def['max']);
                }
            }
            $cmd->save();
        }
    }

    /**
     * Rendu HTML du widget personnalisé du plugin.
     */
    public function toHtml($_version = 'dashboard')
    {
        if (!$this->getConfiguration('isWidgetPlugin')) {
            return eqLogic::toHtml($_version);
        }

        $replace = $this->preToHtml($_version);
        if (!is_array($replace)) {
            return $replace;
        }
        $version = jeedom::versionAlias($_version);

        $refreshCmd = $this->getCmd(null, 'refresh');
        $replace['#refresh_id#'] = is_object($refreshCmd) ? $refreshCmd->getId() : '';
        $replace['#adresse_ip#'] = htmlspecialchars((string)$this->getConfiguration('adresse_ip', ''), ENT_QUOTES, 'UTF-8');

        $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
        foreach (self::WIDGET_CMD_MAP as $logicalId => $placeholders) {
            $cmd = $this->getCmd(null, $logicalId);
            if (is_object($cmd)) {
                $val = $cmd->execCmd();
                $replace[$placeholders['val']] = json_encode($val === null ? '' : (string)$val, $jsonFlags);
                $replace[$placeholders['id']] = $cmd->getId();
            } else {
                $replace[$placeholders['val']] = '""';
                $replace[$placeholders['id']] = '';
            }
        }

        return $this->postToHtml($_version, template_replace($replace, getTemplate('core', $version, 'printerStatus_view', 'printerStatus')));
    }
}

class printerStatusCmd extends cmd
{
    public function execute($_options = array())
    {
        $eqlogic = $this->getEqLogic();
        if (!is_object($eqlogic)) {
            return;
        }
        switch ($this->getLogicalId()) {
            case 'refresh':
                $eqlogic->rafraichir();
                break;
        }
    }
}
