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

class Unit_fcPayOne_Lib_fcporequest extends OxidTestCase
{
    /**
     * Call protected/private method of a class.
     *
     * @param object &$object    Instantiated object that we will run method on.
     * @param string $methodName Method name to call
     * @param array  $parameters Array of parameters to pass into method.
     *
     * @return mixed Method return.
     */
    public function invokeMethod(&$object, $methodName, array $parameters = array())
    {
        $reflection = new \ReflectionClass(get_class($object));
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);

        return $method->invokeArgs($object, $parameters);
    }

    /**
     * Testing _fcpoGetLoggableParameters shortens key, bank and card data
     */
    public function test__fcpoGetLoggableParameters()
    {
        $oTestObject = oxNew('fcporequest');

        $aParameters = array(
            'request' => 'authorization',
            'key' => 'someHashedKey',
            'iban' => 'DE02120300000000202051',
            'bic' => 'BYLADEM1001',
            'bankaccount' => '0000202051',
            'bankcode' => '12030000',
            'pseudocardpan' => '9410010000041234567',
            'cardcvc2' => '123',
            'cardexpiredate' => '3012',
            'lastname' => 'someLastName',
        );

        $aResult = $this->invokeMethod($oTestObject, '_fcpoGetLoggableParameters', array($aParameters));

        $this->assertEquals(array(
            'request' => 'authorization',
            'key' => '***',
            'iban' => '***2051',
            'bic' => '***1001',
            'bankaccount' => '***2051',
            'bankcode' => '***0000',
            'pseudocardpan' => '***4567',
            'cardcvc2' => '***',
            'cardexpiredate' => '***',
            'lastname' => 'someLastName',
        ), $aResult);
    }

    /**
     * Testing _fcpoGetLoggableParameters keeps values which are no parameter list
     */
    public function test__fcpoGetLoggableParameters_NoArray()
    {
        $oTestObject = oxNew('fcporequest');

        $this->assertEquals('someValue', $this->invokeMethod($oTestObject, '_fcpoGetLoggableParameters', array('someValue')));
    }

    /**
     * Returns the request for sendRequestGenericPayment which keeps the token session variable of the success url
     *
     * @param array $aTokenSessionVariables
     * @return fcporequest
     */
    protected function _getGenericPaymentTestObject(&$aTokenSessionVariables)
    {
        $oBasket = $this->getMock('oxBasket', array('getPrice'));
        $oBasket->expects($this->any())->method('getPrice')->willReturn(oxNew('oxPrice'));

        $oSession = $this->getMock('oxSession', array('getBasket'));
        $oSession->expects($this->any())->method('getBasket')->willReturn($oBasket);

        $oHelper = $this->getMock('fcpohelper', array('fcpoGetSession'));
        $oHelper->expects($this->any())->method('fcpoGetSession')->willReturn($oSession);

        $oTestObject = $this->getMock('fcporequest', array('send', '_addRedirectUrls', '_fcpoAddBasketItemsFromSession'));
        $oTestObject->expects($this->any())->method('send')->willReturn(array());
        $oTestObject->expects($this->any())->method('_addRedirectUrls')->willReturnCallback(
            function ($sAbortClass, $sRefNr, $sRedirectFunction, $sToken, $sDeliveryMD5, $blAddAmazonLogoff, $sTokenSessionVariable) use (&$aTokenSessionVariables) {
                $aTokenSessionVariables[] = $sTokenSessionVariable;
            }
        );

        $oProperty = new \ReflectionProperty('fcporequest', '_oFcpoHelper');
        $oProperty->setAccessible(true);
        $oProperty->setValue($oTestObject, $oHelper);

        return $oTestObject;
    }

    /**
     * Testing sendRequestGenericPayment only creates the PayPal Express token for "setexpresscheckout"
     */
    public function testSendRequestGenericPayment_PayPalExpressToken()
    {
        $aTokenSessionVariables = array();

        $oTestObject = $this->_getGenericPaymentTestObject($aTokenSessionVariables);
        $oTestObject->sendRequestGenericPayment(fcpopaypalhelper::PPE_V2_EXPRESS);

        $oTestObject = $this->_getGenericPaymentTestObject($aTokenSessionVariables);
        $oTestObject->sendRequestGenericPayment(fcpopaypalhelper::PPE_V2_EXPRESS, 'someWorkorderId');

        $this->assertEquals(array('fcpoPayPalExpressToken', ''), $aTokenSessionVariables);
    }
}
