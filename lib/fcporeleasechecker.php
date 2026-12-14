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
 * Checks whether a newer release of the PAYONE module has been tagged upstream
 * and shows a notice in the admin via OXID's own error/notice display.
 *
 * The result is kept in OXID's file cache, so GitHub is asked at most once per
 * cache lifetime. Any network or parsing problem is ignored silently.
 */
class fcporeleasechecker
{
    /**
     * Upstream tag list (tags are named vX.Y.Z)
     */
    const FCPO_RELEASE_TAGS_URL = 'https://api.github.com/repos/PAYONE-GmbH/oxid-6/tags';

    /**
     * Page where the admin can get the release
     */
    const FCPO_RELEASE_DOWNLOAD_URL = 'https://github.com/PAYONE-GmbH/oxid-6/tags';

    /**
     * File cache key
     */
    const FCPO_CACHE_KEY = 'fcpo_latest_release';

    /**
     * Cache lifetime after a successful check (seconds)
     */
    const FCPO_CACHE_TTL = 86400;

    /**
     * Cache lifetime after a failed check, e.g. shop is offline (seconds)
     */
    const FCPO_CACHE_TTL_FAILED = 21600;

    /**
     * Request timeout (seconds)
     */
    const FCPO_REQUEST_TIMEOUT = 3;

    /**
     * Helper object for dealing with different shop versions
     *
     * @var fcpohelper
     */
    protected $_oFcpoHelper = null;

    /**
     * Notice is added only once per request
     *
     * @var bool
     */
    protected static $_blNoticeAdded = false;

    /**
     * Init needed data
     */
    public function __construct()
    {
        $this->_oFcpoHelper = oxNew('fcpohelper');
    }

    /**
     * Returns the newest upstream release, or null if it is unknown
     *
     * @return string|null
     */
    public function fcpoGetLatestVersion()
    {
        try {
            $oUtils = $this->_oFcpoHelper->fcpoGetUtils();
            $mCached = $oUtils->fromFileCache(self::FCPO_CACHE_KEY);
            if (is_array($mCached) && array_key_exists('version', $mCached)) {
                return $mCached['version'] ?: null;
            }

            $sLatest = $this->_fcpoFetchLatestVersion();
            $iTtl = $sLatest ? self::FCPO_CACHE_TTL : self::FCPO_CACHE_TTL_FAILED;
            $oUtils->toFileCache(self::FCPO_CACHE_KEY, array('version' => (string) $sLatest), $iTtl);

            return $sLatest;
        } catch (\Throwable $oEx) {
            return null;
        }
    }

    /**
     * Returns the newest upstream release if it is newer than the installed module
     *
     * @return string|null
     */
    public function fcpoGetNewerVersion()
    {
        $sLatest = $this->fcpoGetLatestVersion();
        $sInstalled = $this->_oFcpoHelper->fcpoGetModuleVersion();
        if ($sLatest && $sInstalled && version_compare($sLatest, $sInstalled, '>')) {
            return $sLatest;
        }

        return null;
    }

    /**
     * Adds the "new release available" notice to the admin page currently rendered.
     * Admin templates show it through headitem.tpl / inc_error.tpl.
     *
     * @return bool true if a notice was added
     */
    public function fcpoAddReleaseNotice()
    {
        if (self::$_blNoticeAdded) {
            return false;
        }

        try {
            $sNewVersion = $this->fcpoGetNewerVersion();
            if (!$sNewVersion) {
                return false;
            }

            $oLang = $this->_oFcpoHelper->fcpoGetLang();
            $sMessage = sprintf(
                $oLang->translateString('FCPO_NEW_RELEASE_AVAILABLE', null, true),
                htmlspecialchars($sNewVersion, ENT_QUOTES),
                htmlspecialchars($this->_oFcpoHelper->fcpoGetModuleVersion(), ENT_QUOTES),
                self::FCPO_RELEASE_DOWNLOAD_URL
            );
            $this->_oFcpoHelper->fcpoGetUtilsView()->addErrorToDisplay($sMessage);
            self::$_blNoticeAdded = true;

            return true;
        } catch (\Throwable $oEx) {
            return false;
        }
    }

    /**
     * Picks the highest vX.Y.Z version out of a GitHub tag list
     *
     * @param  string $sResponse JSON response of the tags endpoint
     * @return string|null
     */
    public function fcpoParseLatestVersion($sResponse)
    {
        $aTags = json_decode((string) $sResponse, true);
        if (!is_array($aTags)) {
            return null;
        }

        $sLatest = null;
        foreach ($aTags as $aTag) {
            if (!is_array($aTag) || !isset($aTag['name'])) {
                continue;
            }
            if (!preg_match('/^v?(\d+\.\d+\.\d+)$/', $aTag['name'], $aMatches)) {
                continue;
            }
            if ($sLatest === null || version_compare($aMatches[1], $sLatest, '>')) {
                $sLatest = $aMatches[1];
            }
        }

        return $sLatest;
    }

    /**
     * Asks GitHub for the tag list
     *
     * @return string|null
     */
    protected function _fcpoFetchLatestVersion()
    {
        try {
            $oCurl = oxNew(\OxidEsales\Eshop\Core\Curl::class);
            $oCurl->setMethod('GET');
            $oCurl->setUrl(self::FCPO_RELEASE_TAGS_URL);
            $oCurl->setParameters(array('per_page' => 100));
            $oCurl->setHeader(array(
                'Accept: application/vnd.github+json',
                'User-Agent: PAYONE-OXID-Connector',
            ));
            $oCurl->setOption('CURLOPT_CONNECTTIMEOUT', self::FCPO_REQUEST_TIMEOUT);
            $oCurl->setOption('CURLOPT_TIMEOUT', self::FCPO_REQUEST_TIMEOUT);
            $sResponse = $oCurl->execute();
            if ((int) $oCurl->getStatusCode() !== 200) {
                return null;
            }

            return $this->fcpoParseLatestVersion($sResponse);
        } catch (\Throwable $oEx) {
            return null;
        }
    }
}
