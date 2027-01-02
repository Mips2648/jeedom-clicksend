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

function InstallComposerDependencies() {
    $pluginId = basename(realpath(__DIR__ . '/..'));
    log::add($pluginId, 'info', 'Install composer dependencies');
    log::remove("{$pluginId}_composer");
    $script = escapeshellarg(__DIR__ . '/../resources/install_composer.sh');
    $log = escapeshellarg(log::getPathToLog("{$pluginId}_composer"));
    exec(system::getCmdSudo() . '/bin/bash ' . $script . ' >> ' . $log . ' 2>&1');
}

function clicksend_post_plugin_install() {
    InstallComposerDependencies();
}

function clicksend_install() {
    $pluginId = basename(realpath(__DIR__ . '/..'));

    if (!class_exists($pluginId)) {
        InstallComposerDependencies();
    }
}

function clicksend_update() {
    $pluginId = basename(realpath(__DIR__ . '/..'));

    if (!class_exists($pluginId)) {
        $command = 'sudo bash ' . realpath(__DIR__ . '/../resources/install_composer.sh');
        message::add($pluginId, __('Échec de l\'installation des dépendances composer, consultez le log', __FILE__) . ' ' . $pluginId . '_composer. ' . __('Pour relancer l\'installation, désactivez puis réactivez le plugin, ou exécutez en SSH :', __FILE__) . ' ' . $command);
        return;
    }
}
