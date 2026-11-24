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

set_time_limit(0);
ini_set('memory_limit', '1024M');
ini_set('log_errors', 1);
ini_set('error_log', '../../../log/fcpoErrors.log');

include_once dirname(__FILE__) . "/../../../bootstrap.php";
include_once dirname(__FILE__) . "/statusbase.php";

class fcPayOneTransactionStatusForwarder extends fcPayOneTransactionStatusBase {

    const STATE_STARTING = 'starting';
    const STATE_FINISHED = 'finished';

    /**
     * Map for translating database fields to call params
     * @var array
     */
    protected $_aDbFields2Params = array(
        'FCPO_KEY'=>'key',
        'FCPO_TXACTION'=>'txaction',
        'FCPO_PORTALID'=>'portalid',
        'FCPO_AID'=>'aid',
        'FCPO_CLEARINGTYPE'=>'clearingtype',
        'FCPO_TXTIME'=>'txtime',
        'FCPO_CURRENCY'=>'currency',
        'FCPO_USERID'=>'userid',
        'FCPO_ACCESSNAME'=>'accessname',
        'FCPO_ACCESSCODE'=>'accesscode',
        'FCPO_PARAM'=>'param',
        'FCPO_MODE'=>'mode',
        'FCPO_PRICE'=>'price',
        'FCPO_TXID'=>'txid',
        'FCPO_REFERENCE'=>'reference',
        'FCPO_SEQUENCENUMBER'=>'sequencenumber',
        'FCPO_COMPANY'=>'company',
        'FCPO_FIRSTNAME'=>'firstname',
        'FCPO_LASTNAME'=>'lastname',
        'FCPO_STREET'=>'street',
        'FCPO_ZIP'=>'zip',
        'FCPO_CITY'=>'city',
        'FCPO_EMAIL'=>'email',
        'FCPO_COUNTRY'=>'country',
        'FCPO_SHIPPING_COMPANY'=>'shipping_company',
        'FCPO_SHIPPING_FIRSTNAME'=>'shipping_firstname',
        'FCPO_SHIPPING_LASTNAME'=>'shipping_lastname',
        'FCPO_SHIPPING_STREET'=>'shipping_street',
        'FCPO_SHIPPING_ZIP'=>'shipping_zip',
        'FCPO_SHIPPING_CITY'=>'shipping_city',
        'FCPO_SHIPPING_COUNTRY'=>'shipping_country',
        'FCPO_BANKCOUNTRY'=>'bankcountry',
        'FCPO_BANKACCOUNT'=>'bankaccount',
        'FCPO_BANKCODE'=>'bankcode',
        'FCPO_BANKACCOUNTHOLDER'=>'bankaccountholder',
        'FCPO_CARDEXPIREDATE'=>'cardexpiredate',
        'FCPO_CARDTYPE'=>'cardtype',
        'FCPO_CARDPAN'=>'cardpan',
        'FCPO_CUSTOMERID'=>'customerid',
        'FCPO_BALANCE'=>'balance',
        'FCPO_RECEIVABLE'=>'receivable',
        'FCPO_CLEARING_BANKACCOUNTHOLDER'=>'clearing_bankaccountholder',
        'FCPO_CLEARING_BANKACCOUNT'=>'clearing_bankaccount',
        'FCPO_CLEARING_BANKCODE'=>'clearing_bankcode',
        'FCPO_CLEARING_BANKNAME'=>'clearing_bankname',
        'FCPO_CLEARING_BANKBIC'=>'clearing_bankbic',
        'FCPO_CLEARING_BANKIBAN'=>'clearing_bankiban',
        'FCPO_CLEARING_LEGALNOTE'=>'clearing_legalnote',
        'FCPO_CLEARING_DUEDATE'=>'clearing_duedate',
        'FCPO_CLEARING_REFERENCE'=>'clearing_reference',
        'FCPO_CLEARING_INSTRUCTIONNOTE'=>'clearing_instructionnote',
    );

    /**
     * Central handling of forward request
     *
     * @param void
     * @return void
     */
    public function handleForwarding() {
        try {
            $this->_isKeyValid();
            $this->_isJobAlreadyRunning();
            $this->_setJobState(self::STATE_STARTING);
            $this->_forwardRequests();
            $this->_setJobState(self::STATE_FINISHED);
        } catch (Exception $e) {
            echo "Error occured! Please check logfile for details.\n";
            $this->_logException($e->getMessage());
            exit(1);
        }
    }

    /**
     * Setting current state of job
     *
     * @param $sState
     * @return void
     * @throws Exception
     */
    protected function _setJobState($sState)
    {
        try {
            $sProcessFile = $this->_getProcessFilePath();
            $iPid = getmypid();
            $this->_logForwardMessage($sState.' job with PID '.$iPid);

            if ($sState == self::STATE_STARTING) {
                $oProcessFile = fopen($sProcessFile, 'w');
                fwrite($oProcessFile, $iPid);
                fclose($oProcessFile);
                return;
            }

            if ($sState == self::STATE_FINISHED) {
                unlink($sProcessFile);
                return;
            }
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Checks if a forward job is currently running
     *
     * @param void
     * @return void
     * @throws Exception
     */
    protected function _isJobAlreadyRunning()
    {
        $blProcessFileExists = $this->_checkProcessFileExists();
        if (!$blProcessFileExists) {
            return;
        }

        try {
            $this->_checkProcessExists();
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Deeply checking if former process still exists. If not processfile
     * should be cleaned up and reported so we don't run into eternal loops.
     * Killing processes is explicitely not done here due this should be
     * handled by OS
     *
     * @param void
     * @return void
     * @throws Exception
     */
    protected function _checkProcessExists()
    {
        $sProcessFile = $this->_getProcessFilePath();
        $iPid = (int) file_get_contents($sProcessFile);

        if ($iPid === 0) {
            unlink($sProcessFile);
            $sMessage =
                'Processfile did not contain a valid PID! '.
                'Deleted processfile for next run.';
            throw new Exception($sMessage);
        }

        if (file_exists( "/proc/$iPid" )){
            throw new Exception('Cronjob already running! Abort current attempt.');
        }

        unlink($sProcessFile);
        $sMessage =
            'Former started process '.$iPid.' no longer exists! '.
            'Deleted processfile for next run.';
        throw new Exception($sMessage);
    }

    /**
     * Checking if process file exists
     *
     * @param void
     * @return bool
     */
    protected function _checkProcessFileExists()
    {
        $sProcessFile = $this->_getProcessFilePath();
        return file_exists($sProcessFile);
    }

    /**
     * Returns path to processfile
     *
     * @param void
     * @return string
     */
    protected function _getProcessFilePath()
    {
        $oViewConf = oxNew('oxViewConfig');
        $sTmpPath = $oViewConf->fcpoGetDataDirPath();
        $oViewConf->fcpoCreateDataDir($sTmpPath);
        $sFile = "forwardprocess.txt";

        return $sTmpPath.$sFile;
    }

    /**
     * Calls via web are only made by the shop itself (status.php, transaction log in admin)
     * for a single status message and are signed with a token for this message.
     * Calls from command line need no token.
     *
     * @param void
     * @return void
     * @throws Exception
     */
    protected function _isKeyValid()
    {
        if (defined('STDIN')) {
            return;
        }

        $sStatusmessageId = $this->_getPostedStatusmessageId();
        $sToken = (string) filter_input(INPUT_POST, 'token');
        $oViewConf = oxNew('oxViewConfig');

        if ($sStatusmessageId === '' || !hash_equals($oViewConf->fcpoGetForwardToken($sStatusmessageId), $sToken)) {
            throw new Exception('Invalid key!');
        }
    }

    /**
     * Returns the status message id of the request
     *
     * @return string
     */
    protected function _getPostedStatusmessageId()
    {
        return (string) filter_input(INPUT_POST, 'statusmessageid');
    }

    /**
     * Get requests to forward to and trigger forwarding
     *
     * @param void
     * @return void
     * @throws
     */
    protected function _forwardRequests()
    {
        try {

            $sQuery = "
                SELECT
                    OXID,
                    FCSTATUSMESSAGEID,
                    FCSTATUSFORWARDID
                FROM fcpostatusforwardqueue
                WHERE FCFULFILLED = '0'
            ";
            $aParams = [];

            $sLimitStatusMessageId = $this->_getPostedStatusmessageId();

            if ($sLimitStatusMessageId) {
                $this->_createMissingQueueEntries($sLimitStatusMessageId);
                $sQuery .= " AND FCSTATUSMESSAGEID = :sLimitStatusMessageId";
                $aParams['sLimitStatusMessageId'] = $sLimitStatusMessageId;
            }

            $oDb = $this->_fcpoGetPdoDb();
            $aRows = $oDb->fetchAllAssociative($sQuery, $aParams);

            $this->_logForwardMessage('Found requests to forward: '.print_r($aRows, true));

            foreach ($aRows as $aRow) {
                $sQueueId = $aRow['OXID'];
                $sStatusmessageId = $aRow['FCSTATUSMESSAGEID'];
                $sForwardId = $aRow['FCSTATUSFORWARDID'];

                $this->_forwardRequest($sQueueId, $sForwardId, $sStatusmessageId);
            }
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Forward request from queue
     *
     * @param $sQueueId
     * @param $sForwardId
     * @param $sStatusmessageId
     * @return void
     * @throws
     */
    protected function _forwardRequest($sQueueId, $sForwardId, $sStatusmessageId) {
        try {
            $oConfig = \OxidEsales\Eshop\Core\Registry::getConfig();
            $sConfTimeout = $oConfig->getConfigParam('sTransactionRedirectTimeout');
            $iTimeout = ($sConfTimeout) ? (int) $sConfTimeout : 10;
            $aParams = $this->_fetchPostParams($sStatusmessageId);
            $sParams = $aParams['string'];
            $aRequest = $aParams['array'];
            $aForwardData = $this->_getForwardData($sForwardId);

            $sUrl = $aForwardData['url'];
            $this->_logForwardMessage('Trying to forward to url: '.$sUrl.'...');
            $this->_logForwardMessage($sParams);
            $sParams = substr($sParams,1);

            $oCurl = curl_init($sUrl);
            curl_setopt($oCurl, CURLOPT_POST, 1);
            curl_setopt($oCurl, CURLOPT_POSTFIELDS, $sParams);
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($oCurl, CURLOPT_TIMEOUT, $iTimeout);

            $mResult = curl_exec($oCurl);
            $mCurlInfo = curl_getinfo($oCurl);
            $blValidResult = (is_string($mResult) && trim($mResult) == 'TSOK');
            $this->_setForwardingResult($sQueueId, $blValidResult, $aRequest, $mResult, $mCurlInfo);
        } catch (Exception $e) {
            throw $e;
        }

        curl_close($oCurl);
    }

    /**
     * Updates processed queue entry with current data
     *
     * @param $sQueueId
     * @param $blValidResult
     * @param $aRequest
     * @param $mResult
     * @param $mCurlInfo
     * @throws Exception
     */
    protected function _setForwardingResult($sQueueId, $blValidResult, $aRequest, $mResult, $mCurlInfo)
    {
        try {
            $oDb = $this->_fcpoGetPdoDb();

            $sFulfilled = ($blValidResult) ? '1' : '0';
            $sRequest = print_r($aRequest, true);
            $sResponse = (string) $mResult;
            $sResponseInfo = (string) print_r($mCurlInfo, true);

            $sQuery = "
                UPDATE fcpostatusforwardqueue
                SET
                    FCTRIES = FCTRIES+1,
                    FCLASTTRY = NOW(),
                    FCLASTREQUEST = :sRequest,
                    FCLASTRESPONSE = :sResponse,
                    FCRESPONSEINFO = :sResponseInfo,
                    FCFULFILLED = :sFulfilled
                WHERE
                    OXID = :sQueueId;
            ";
            $aParams = [
                'sRequest' => $sRequest,
                'sResponse' => $sResponse,
                'sResponseInfo' => $sResponseInfo,
                'sFulfilled' => $sFulfilled,
                'sQueueId' => $sQueueId
            ];

            $this->_logForwardMessage("Updating Request with query:\n".$sQuery."\nParameters:".(print_r($aParams, true))."\n");

            $oDb->executeStatement($sQuery, $aParams);
            unset($aParams);

            // update entry in transactionlog table for filtering tries and status
            $sForwardState = ($blValidResult) ? 'OK' : 'ERROR';

            $sQueryUpdateTransactionlog = "
                UPDATE fcpotransactionstatus
                SET 
                    FCPO_FORWARD_TRIES = FCPO_FORWARD_TRIES+1,
                    FCPO_FORWARD_STATE = :sForwardState
                WHERE
                    FCPO_TXID = :sTxId 
                AND 
                    FCPO_TXACTION = :sTxAction";

            $aParams = [
                'sForwardState' => $sForwardState,
                'sTxId' => $aRequest['txid'],
                'sTxAction' => $aRequest['txaction'],
            ];

            $this->_logForwardMessage("Updating transaction log with query:\n".$sQueryUpdateTransactionlog."\nParameters:".(print_r($aParams, true))."\n");
            $oDb->executeStatement($sQueryUpdateTransactionlog, $aParams);

        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Collects request data from database and prepare result
     *
     * @param $sStatusmessageId
     * @return array
     * @throws
     */
    protected function _fetchPostParams($sStatusmessageId)
    {
        try {
            $oDb = $this->_fcpoGetPdoDb();

            $sQuery = "
                SELECT * 
                FROM fcpotransactionstatus 
                WHERE OXID= :sStatusmessageId";
            $aRow = $oDb->fetchAssociative($sQuery, [
                'sStatusmessageId' => $sStatusmessageId
            ]);

            if ($aRow === false) {
                $sExceptionMessage = 'Could not find transaction status message for ID '.$sStatusmessageId.'!';
                throw new Exception($sExceptionMessage);
            }

            $aRequestParams = $this->_cleanParams($aRow);
            $sParams = '';
            foreach($aRequestParams as $sKey => $mValue) {
                $sParams .= $this->_addParam($sKey, $mValue);
            }

            return array(
                'string' => $sParams,
                'array' => $aRequestParams,
            );
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Removes all empty params and translate db fields to corresponding
     * call
     *
     * @param $aParams
     * @return array
     */
    protected function _cleanParams($aParams)
    {
        $aCleanedParams = array();
        foreach ($aParams as $sKey => $sValue) {
            $blValid = (
                isset($this->_aDbFields2Params[$sKey]) &&
                $sValue != ''
            );
            if (!$blValid) {
                continue;
            }
            if ($sKey === 'FCPO_TXTIME') {
                $sValue = strtotime($sValue);
            }
            $sCallKey = $this->_aDbFields2Params[$sKey];
            $aCleanedParams[$sCallKey] = $sValue;
        }

        return $aCleanedParams;
    }

    /**
     * Returns elementary forward data
     *
     * @param $sForwardId
     * @return
     * @throws
     */
    protected function _getForwardData($sForwardId)
    {
        $oDb = $this->_fcpoGetPdoDb();
        $sQuery = "
                SELECT 
                    FCPO_URL,
                    FCPO_TIMEOUT
                FROM fcpostatusforwarding 
                WHERE OXID = :sForwardId";
        $aRow = $oDb->fetchAssociative($sQuery, [
            'sForwardId' => $sForwardId
        ]);

        if ($aRow === false) {
            throw new Exception('Could not find forward data for ID '.$sForwardId.'!');
        }

        return array(
            'url' => $aRow['FCPO_URL'],
            'timeout' => $aRow['FCPO_TIMEOUT'],
        );
    }

    /**
     * If new redirect targets have been added for given statusmessage, create
     * referring queue entries
     *
     * @param string $sStatusmessageId
     * @return void
     * @throws Exception
     */
    protected function _createMissingQueueEntries($sStatusmessageId) {
        try {
            $aParams = $this->_fetchPostParams($sStatusmessageId);
            $aRequest = $aParams['array'];
            $sPayoneStatus = $aRequest['txaction'];
            $this->_addQueueEntries($sStatusmessageId, $sPayoneStatus);
        } catch (Exception $e) {
            throw $e;
        }
    }
}

$oScript = oxNew('fcPayOneTransactionStatusForwarder');
$oScript->handleForwarding();
