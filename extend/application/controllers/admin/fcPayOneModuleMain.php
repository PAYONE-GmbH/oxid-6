<?php

/**
 * PAYONE OXID Connector is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * PAYONE OXID Connector is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public License
 * along with PAYONE OXID Connector.  If not, see <http://www.gnu.org/licenses/>.
 *
 * @link      http://www.payone.de
 * @copyright (C) Payone GmbH
 * @version   OXID eShop CE
 */

/**
 * Extensions -> Modules -> PAYONE (Overview): shows a notice when a newer release exists
 */
class fcPayOneModuleMain extends fcPayOneModuleMain_parent
{
    /**
     * @return string
     */
    public function render()
    {
        $sTemplate = parent::render();

        $oModule = isset($this->_aViewData['oModule']) ? $this->_aViewData['oModule'] : null;
        if ($oModule && $oModule->getId() === 'fcpayone') {
            oxNew('fcporeleasechecker')->fcpoAddReleaseNotice();
        }

        return $sTemplate;
    }
}
