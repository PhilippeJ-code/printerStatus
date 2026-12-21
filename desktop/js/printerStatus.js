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

var eqLogicId = -1;

$("#table_cmd").sortable({
    axis: "y",
    cursor: "move",
    items: ".cmd",
    placeholder: "ui-state-highlight",
    tolerance: "intersect",
    forcePlaceholderSize: true
});

/*
 * Fonction permettant l'affichage des commandes dans l'équipement
 */
function addCmdToTable(_cmd) {
    if (!isset(_cmd)) {
        _cmd = {configuration: {}};
    }
    if (!isset(_cmd.configuration)) {
        _cmd.configuration = {};
    }
    var tr = '<tr class="cmd" data-cmd_id="' + init(_cmd.id) + '">';
    tr += '<td>';
    tr += '<span class="cmdAttr" data-l1key="id" style="display:none;"></span>';
    tr += '<input class="cmdAttr form-control input-sm" data-l1key="name" style="width : 200px;" placeholder="{{Nom}}">';
    tr += '</td>';
    tr += '<td>';
    tr += '<span class="type" type="' + init(_cmd.type) + '">' + jeedom.cmd.availableType() + '</span>';
    tr += '<span class="subType" subType="' + init(_cmd.subType) + '"></span>';
    tr += '</td>';
    tr += '<td>';
    tr += '<span><label class="checkbox-inline"><input type="checkbox" class="cmdAttr checkbox-inline" data-l1key="isVisible" checked/>{{Afficher}}</label></span> ';
    tr += '<span><label class="checkbox-inline"><input type="checkbox" class="cmdAttr checkbox-inline" data-l1key="isHistorized"/>{{Historiser}}</label></span> ';
    tr += '</td>';
    tr += '<td>';
    if (is_numeric(_cmd.id)) {
        tr += '<a class="btn btn-default btn-xs cmdAction" data-action="configure"><i class="fas fa-cogs"></i></a> ';
        tr += '<a class="btn btn-default btn-xs cmdAction" data-action="test"><i class="fas fa-rss"></i> {{Tester}}</a>';
    }
    tr += '<i class="fas fa-minus-circle pull-right cmdAction cursor" data-action="remove"></i>';
    tr += '</td>';
    tr += '</tr>';
    $('#table_cmd tbody').append(tr);
    $('#table_cmd tbody tr:last').setValues(_cmd, '.cmdAttr');
    if (isset(_cmd.type)) {
        $('#table_cmd tbody tr:last .cmdAttr[data-l1key=type]').value(init(_cmd.type));
    }
    jeedom.cmd.changeType($('#table_cmd tbody tr:last'), init(_cmd.subType));
}

function printEqLogic(_eqLogic) {
    eqLogicId = _eqLogic.id;
    var cfg = _eqLogic.configuration || {};
    if (typeof cfg.check_ping === 'undefined') {
        $('.eqLogicAttr[data-l1key=configuration][data-l2key=check_ping]').prop('checked', true);
    }
    if (typeof cfg.snmp_version === 'undefined' || cfg.snmp_version === '') {
        $('.eqLogicAttr[data-l1key=configuration][data-l2key=snmp_version]').val('1');
    }
}

// Click pour importation
$('#idImporter').on('click', function () {
    if (!eqLogicId || eqLogicId == -1) {
        $('#div_alert').showAlert({ message: "{{Veuillez d'abord sauvegarder l'équipement avant d'importer un profil.}}", level: 'warning' });
        return;
    }
    var nomImprimante = $('#idListeImprimantes').val();
    if (!nomImprimante) {
        $('#div_alert').showAlert({ message: '{{Aucun profil imprimante sélectionné.}}', level: 'warning' });
        return;
    }

    $.ajax({
        type: "POST",
        url: "plugins/printerStatus/core/ajax/printerStatus.ajax.php",
        data: {
            action: "importer",
            id: eqLogicId,
            nomImprimante: nomImprimante
        },
        dataType: 'json',
        global: false,
        error: function (request, status, error) {
            handleAjaxError(request, status, error);
        },
        success: function (data) {
            if (data.state != 'ok') {
                $('#div_alert').showAlert({ message: data.result, level: 'danger' });
                return;
            }
            if (data.result && typeof data.result === 'object') {
                Object.keys(data.result).forEach(function (configKey) {
                    $('.eqLogicAttr[data-l1key=configuration][data-l2key="' + configKey + '"]').val(data.result[configKey]);
                });
            }
            $('#div_alert').showAlert({ message: '{{Importation des OIDs effectuée avec succès.}}', level: 'success' });
        }
    });
});

// Click pour exportation
$('#idExporter').on('click', function () {
    if (!eqLogicId || eqLogicId == -1) {
        $('#div_alert').showAlert({ message: "{{Veuillez d'abord sauvegarder l'équipement avant d'exporter un profil.}}", level: 'warning' });
        return;
    }
    var nomImprimante = ($('#idNomImprimante').val() || '').trim();
    if (!nomImprimante) {
        $('#div_alert').showAlert({ message: "{{Veuillez saisir un nom d'imprimante pour l'exportation.}}", level: 'warning' });
        return;
    }

    $.ajax({
        type: "POST",
        url: "plugins/printerStatus/core/ajax/printerStatus.ajax.php",
        data: {
            action: "exporter",
            id: eqLogicId,
            nomImprimante: nomImprimante
        },
        dataType: 'json',
        global: false,
        error: function (request, status, error) {
            handleAjaxError(request, status, error);
        },
        success: function (data) {
            if (data.state != 'ok') {
                $('#div_alert').showAlert({ message: data.result, level: 'danger' });
                return;
            }
            var savedName = (data.result && data.result.nomImprimante) ? data.result.nomImprimante : nomImprimante;
            var $select = $('#idListeImprimantes');
            var exists = false;
            $select.find('option').each(function () {
                if ($(this).val() === savedName) {
                    exists = true;
                    return false;
                }
            });
            if (!exists) {
                $select.append($('<option></option>').val(savedName).text(savedName));
            }
            $select.val(savedName);
            $('#idNomImprimante').val('');
            $('#div_alert').showAlert({ message: '{{Exportation du profil effectuée avec succès.}}', level: 'success' });
        }
    });
});
