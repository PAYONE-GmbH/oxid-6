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
 
class fcPayOneThankyouView extends fcPayOneThankyouView_parent
{
    
    
    /**
     * Helper object for dealing with different shop versions
     *
     * @var object
     */
    protected $_oFcpoHelper = null;
    
    /**
     * Instance of oxdb
     *
     * @var object
     */
    protected $_oFcpoDb = null;

    /**
     * Mandate pdf url
     *
     * @var string
     */
    protected $_sMandatePdfUrl = null;

    /**
     * Flag indicates if current order is/was of type amazon
     * @var bool
     */
    protected $_blIsAmazonOrder = false;

    
    /**
     * init object construction
     * 
     * @return null
     */
    public function __construct() 
    {
        parent::__construct();
        $this->_oFcpoHelper = oxNew('fcpohelper');
        $this->_oFcpoDb     = oxDb::getDb();
    }


    /**
     * Returns generated mandate pdf url and deletes it from session afterwards
     * 
     * @param  void
     * @return string
     */
    public function fcpoGetMandatePdfUrl() 
    {
        $sPdfUrl    = false;
        $oConfig    = $this->getConfig();
        $oOrder     = $this->getOrder();


        if($oOrder->oxorder__oxpaymenttype->value == 'fcpodebitnote' && $oConfig->getConfigParam('blFCPOMandateDownload')) {
            $sMandateIdentification = false;
            $oPayment = $this->_oFcpoHelper->getFactoryObject('oxPayment');
            $oPayment->load($oOrder->oxorder__oxpaymenttype->value);
            $sMode = $oPayment->fcpoGetOperationMode();

            $aMandate = $this->_oFcpoHelper->fcpoGetSessionVariable('fcpoMandate');

            if($aMandate && array_key_exists('mandate_identification', $aMandate) !== false) {
                $sMandateIdentification = $aMandate['mandate_identification'];
            }


            if($sMandateIdentification && $aMandate['mandate_status'] == 'active') {
                $oPayment->fcpoAddMandateToDb($oOrder->getId(), $sMandateIdentification);
                $sPdfUrl = $oConfig->getShopUrl()."modules/fc/fcpayone/download.php?id=".$oOrder->getId();
            } elseif($sMandateIdentification && $sMode && $oOrder) {
                $oPORequest = $this->_oFcpoHelper->getFactoryObject('fcporequest');
                $sPdfUrl = $oPORequest->sendRequestGetFile($oOrder->getId(), $sMandateIdentification, $sMode);
            }
        }
        $this->_sMandatePdfUrl = $sPdfUrl;
        $this->_oFcpoHelper->fcpoDeleteSessionVariable('fcpoMandate');
        
        return $this->_sMandatePdfUrl;
    }
    
    
    /**
     * Method checks if any error occured (appointment-error, fraud etc.)
     * 
     * @param  void
     * @return bool
     */
    public function fcpoOrderHasProblems()
    {
        $oOrder     = $this->getOrder();
        $blIsPayone = $oOrder->isPayOnePaymentType();

        $blReturn = (
            $blIsPayone &&
            $oOrder->oxorder__oxfolder->value == 'ORDERFOLDER_PROBLEMS' &&
            $oOrder->oxorder__oxtransstatus->value == 'ERROR'
        );

        return $blReturn;
    }
    
    
    /**
     * Remembers the order for the mandate download before triggering the parent method
     *
     * @param  void
     * @return string
     */
    public function render()
    {
        $this->_fcpoSetMandateOrderId();

        $this->_fcpoHandleAmazonThankyou();
        $this->_fcpoDeleteSessionVariablesOnOrderFinish();

        $sReturn = parent::render();

        return $sReturn;
    }

    /**
     * Guests have no account to download the mandate later on, so the id of
     * the finished guest order is kept in session for download.php
     *
     * @param void
     * @return void
     */
    protected function _fcpoSetMandateOrderId()
    {
        $this->_oFcpoHelper->fcpoDeleteSessionVariable('sFcpoMandateOrderId');

        $oUser = $this->getUser();
        $oOrder = $this->getOrder();
        if (!$oUser || !$oOrder) {
            return;
        }

        $blIsGuest = ($oUser->oxuser__oxpassword->value == '');
        if ($blIsGuest) {
            $this->_oFcpoHelper->fcpoSetSessionVariable('sFcpoMandateOrderId', $oOrder->getId());
        }
    }

    /**
     * Deletes session variables that should not last after finishing order
     *
     * @param void
     * @return void
     */
    protected function _fcpoDeleteSessionVariablesOnOrderFinish()
    {
        $this->_oFcpoHelper->fcpoDeleteSessionVariable('fcpoRefNr');
        $this->_oFcpoHelper->fcpoDeleteSessionVariable('klarna_authorization_token');
        $this->_oFcpoHelper->fcpoDeleteSessionVariable('klarna_client_token');
    }

    /**
     * Returns if current order is of type amazon
     *
     * @param void
     * @return bool
     */
    public function fcpoIsAmazonOrder()
    {
        return $this->_blIsAmazonOrder;
    }

    /**
     * Loggs off Amazon if this is an Amazon order
     *
     * @param void
     * @return void
     */
    protected function _fcpoHandleAmazonThankyou()
    {
        $blIsAmazonOrder = $this->_fcpoDetermineAmazonOrder();
        if ($blIsAmazonOrder) {
            $this->_blIsAmazonOrder = true;
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('sAmazonLoginAccessToken');
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('fcpoAmazonWorkorderId');
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('fcpoAmazonReferenceId');
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('fcpoAmazonPayAddressWidgetLocked');
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('amazonRefNr');
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('usr');
            $this->_oFcpoHelper->fcpoDeleteSessionVariable('fcpoAmazonPayOrderIsPending');
        }
    }

    /**
     * Checks if current order is of type amazon
     *
     * @param void
     * @return bool
     */
    protected function _fcpoDetermineAmazonOrder() {
        $blReturn = false;
        $sAmazonLoginAccessToken = $this->_oFcpoHelper->fcpoGetSessionVariable('sAmazonLoginAccessToken');
        if ($sAmazonLoginAccessToken) {
            $blReturn = true;
        }

        return $blReturn;
    }

    /**
     * View controller getter for deciding if clearing data should be shown
     *
     * @param void
     * @return bool
     */
    public function fcpoShowClearingData()
    {
        $oOrder = $this->getOrder();

        $blShowClearingData =
            $oOrder->fcpoShowClearingData($oOrder);

        return $blShowClearingData;
    }
}