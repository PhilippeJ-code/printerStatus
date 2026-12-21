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

require_once dirname(__FILE__) . '/../../../core/php/core.inc.php';

function printerStatus_default_crons()
{
    return array(
        'functionality::cron::enable'       => 0,
        'functionality::cron5::enable'      => 0,
        'functionality::cron10::enable'     => 0,
        'functionality::cron15::enable'     => 0,
        'functionality::cron30::enable'     => 1,
        'functionality::cronHourly::enable' => 0,
        'functionality::cronDaily::enable'  => 0,
    );
}

// Fonction exécutée automatiquement après l'installation du plugin
function printerStatus_install()
{
    foreach (printerStatus_default_crons() as $key => $default) {
        config::save($key, $default, 'printerStatus');
    }
}

// Fonction exécutée automatiquement après la mise à jour du plugin
function printerStatus_update()
{
    foreach (printerStatus_default_crons() as $key => $default) {
        if (config::byKey($key, 'printerStatus', -1) == -1) {
            config::save($key, $default, 'printerStatus');
        }
    }

    foreach (printerStatus::byType('printerStatus') as $printerStatus) {
        $printerStatus->save();
    }
}

// Fonction exécutée automatiquement après la suppression du plugin
function printerStatus_remove()
{
}
