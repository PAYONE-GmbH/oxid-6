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

use OxidEsales\Eshop\Core\UtilsObject;
use OxidEsales\EshopCommunity\Application\Model\Payment;
use OxidEsales\Eshop\Core\Field;

class fcporedirecthelperTest extends OxidTestCase
{
    public function testGetErrorUrl()
    {
        $sExpected = 'abortTest';

        $oClassToTest = new fcporedirecthelper();
        $sResult = $oClassToTest->getErrorUrl($sExpected, true);

        $this->assertStringContainsString($sExpected, $sResult);
        $this->assertStringContainsString('fcpoamzaction=logoff', $sResult);
    }

    public function testGetSuccessUrl()
    {
        $oSession = $this->getMockBuilder(\OxidEsales\Eshop\Core\Session::class)->disableOriginalConstructor()->getMock();
        $oSession->method('sid')->willReturn('sid12345');

        $oConfig = $this->getMockBuilder(\OxidEsales\Eshop\Core\Config::class)->disableOriginalConstructor()->getMock();
        $oConfig->method('getCurrentShopUrl')->willReturn('shopURL');

        $oHelper = $this->getMockBuilder(fcpohelper::class)->disableOriginalConstructor()->getMock();
        $oHelper->method('fcpoGetRequestParameter')->willReturn('testValue');
        $oHelper->method('fcpoGetSession')->willReturn($oSession);
        $oHelper->method('fcpoGetConfig')->willReturn($oConfig);

        UtilsObject::setClassInstance(fcpohelper::class, $oHelper);

        $oClassToTest = new fcporedirecthelper();
        $sResult = $oClassToTest->getSuccessUrl('testRefNr', false, false, false);

        $this->assertStringContainsString('sid12345', $sResult);
        $this->assertStringContainsString('testValue', $sResult);
        $this->assertStringContainsString('testRefNr', $sResult);
        $this->assertStringContainsString('shopURL', $sResult);

        UtilsObject::resetClassInstances();
    }

    /**
     * Returns a helper mock which keeps the session variables in $aSession
     *
     * @param array $aSession
     * @return fcpohelper
     */
    protected function getHelperWithSession(&$aSession)
    {
        $oSession = $this->getMockBuilder(\OxidEsales\Eshop\Core\Session::class)->disableOriginalConstructor()->getMock();
        $oSession->method('sid')->willReturn('');

        $oConfig = $this->getMockBuilder(\OxidEsales\Eshop\Core\Config::class)->disableOriginalConstructor()->getMock();
        $oConfig->method('getCurrentShopUrl')->willReturn('shopURL');

        $oHelper = $this->getMockBuilder(fcpohelper::class)->disableOriginalConstructor()->getMock();
        $oHelper->method('fcpoGetRequestParameter')->willReturn(null);
        $oHelper->method('fcpoGetSession')->willReturn($oSession);
        $oHelper->method('fcpoGetConfig')->willReturn($oConfig);
        $oHelper->method('fcpoGetSessionVariable')->willReturnCallback(function ($sName) use (&$aSession) {
            return isset($aSession[$sName]) ? $aSession[$sName] : null;
        });
        $oHelper->method('fcpoSetSessionVariable')->willReturnCallback(function ($sName, $mValue) use (&$aSession) {
            $aSession[$sName] = $mValue;
        });

        return $oHelper;
    }

    /**
     * Testing getSuccessUrl adds a new token for every url and keeps the delivery address hash in session
     */
    public function testGetSuccessUrl_TokenAndDeliveryAddressHash()
    {
        $aSession = array();
        UtilsObject::setClassInstance(fcpohelper::class, $this->getHelperWithSession($aSession));

        $oClassToTest = new fcporedirecthelper();
        $sResult = $oClassToTest->getSuccessUrl('testRefNr', false, 'someStoken', 'someDeliveryHash');
        $sFirstToken = $aSession['fcpoSuccessToken'];
        $sSecondResult = $oClassToTest->getSuccessUrl('testRefNr', false, 'someStoken', 'someDeliveryHash');

        UtilsObject::resetClassInstances();

        $this->assertEquals(32, strlen($sFirstToken));
        $this->assertStringContainsString('&fcpotoken=' . $sFirstToken, $sResult);
        $this->assertNotEquals($sFirstToken, $aSession['fcpoSuccessToken']);
        $this->assertStringContainsString('&fcpotoken=' . $aSession['fcpoSuccessToken'], $sSecondResult);
        $this->assertStringNotContainsString('someDeliveryHash', $sResult);
        $this->assertEquals('someDeliveryHash', $aSession['fcpoDeliveryAddressMD5']);
    }

    /**
     * Testing getSuccessUrl saves the token in the given session variable
     */
    public function testGetSuccessUrl_OtherTokenSessionVariable()
    {
        $aSession = array('fcpoSuccessToken' => 'someToken');
        UtilsObject::setClassInstance(fcpohelper::class, $this->getHelperWithSession($aSession));

        $oClassToTest = new fcporedirecthelper();
        $sResult = $oClassToTest->getSuccessUrl(false, 'someFunction', false, false, 'someTokenVariable');

        UtilsObject::resetClassInstances();

        $this->assertEquals('someToken', $aSession['fcpoSuccessToken']);
        $this->assertEquals(32, strlen($aSession['someTokenVariable']));
        $this->assertStringContainsString('&fcpotoken=' . $aSession['someTokenVariable'], $sResult);
    }

    /**
     * Testing getSuccessUrl without token
     */
    public function testGetSuccessUrl_WithoutToken()
    {
        $aSession = array('fcpoSuccessToken' => 'someToken');
        UtilsObject::setClassInstance(fcpohelper::class, $this->getHelperWithSession($aSession));

        $oClassToTest = new fcporedirecthelper();
        $sResult = $oClassToTest->getSuccessUrl(false, 'someFunction', false, false, '');

        UtilsObject::resetClassInstances();

        $this->assertStringNotContainsString('fcpotoken', $sResult);
        $this->assertStringContainsString('&fnc=someFunction', $sResult);
        $this->assertEquals(array('fcpoSuccessToken' => 'someToken'), $aSession);
    }

    public function testDestroyInstance()
    {
        $this->assertNull(fcporedirecthelper::destroyInstance());
    }
}
