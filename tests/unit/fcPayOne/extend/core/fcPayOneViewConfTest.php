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

class Unit_fcPayOne_Extend_Core_fcPayOneViewConf extends OxidTestCase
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
     * Set protected/private attribute value
     *
     * @param object &$object      Instantiated object that we will run method on.
     * @param string $propertyName property that shall be set
     * @param array  $value        value to be set
     *
     * @return mixed Method return.
     */
    public function invokeSetAttribute(&$object, $propertyName, $value) 
    {
        $reflection = new \ReflectionClass(get_class($object));
        $property = $reflection->getProperty($propertyName);
        $property->setAccessible(true);

        $property->setValue($object, $value);
    }
    
    
    /**
     * Testing fcpoGetModulePath for coverage
     */
    public function test_fcpoGetModulePath_Coverage() 
    {
        $oTestObject = $this->getMock('fcPayOneViewConf', array('getModulePath'));
        $oTestObject->expects($this->any())->method('getModulePath')->will($this->returnValue('someValue'));

        $this->assertEquals('someValue', $oTestObject->fcpoGetModulePath());
    }

    /**
     * Testing fcpoGetModuleUrl for coverage
     */
    public function test_fcpoGetModuleUrl_Coverage() 
    {
        $oTestObject = $this->getMock('fcPayOneViewConf', array('getModuleUrl'));
        $oTestObject->expects($this->any())->method('getModuleUrl')->will($this->returnValue('someValue'));

        $this->assertEquals('someValue', $oTestObject->fcpoGetModuleUrl());
    }

    /**
     * Testing fcpoGetAdminModuleImgUrl for coverage
     */
    public function test_fcpoGetAdminModuleImgUrl_Coverage() 
    {
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetModuleUrl'));
        $oTestObject->expects($this->any())->method('fcpoGetModuleUrl')->will($this->returnValue('someValue/'));

        $this->assertEquals('someValue/out/admin/img/', $oTestObject->fcpoGetAdminModuleImgUrl());
    }

    /**
     * Testing fcpoGetAbsModuleJsPath for coverage
     */
    public function test_fcpoGetAbsModuleJsPath_Coverage() 
    {
        $sMockFile = 'someFile';
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetModulePath'));
        $oTestObject->expects($this->any())->method('fcpoGetModulePath')->will($this->returnValue('someValue/'));

        $this->assertEquals('someValue/out/src/js/someFile', $oTestObject->fcpoGetAbsModuleJsPath($sMockFile));
    }

    /**
     * Testing fcpoGetModuleJsPath for coverage
     */
    public function test_fcpoGetModuleJsPath_Coverage() 
    {
        $sMockFile = 'someFile';
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetModuleUrl'));
        $oTestObject->expects($this->any())->method('fcpoGetModuleUrl')->will($this->returnValue('someValue/'));

        $this->assertEquals('someValue/out/src/js/someFile', $oTestObject->fcpoGetModuleJsPath($sMockFile));
    }

    /**
     * Testing fcpoGetIntShopVersion for coverage
     */
    public function test_fcpoGetIntShopVersion_Coverage() 
    {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetIntShopVersion')->will($this->returnValue(4800));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(4800, $oTestObject->fcpoGetIntShopVersion());
    }

    /**
     * Testing fcpoGetModuleCssPath for coverage
     */
    public function test_fcpoGetModuleCssPath_Coverage() 
    {
        $sMockFile = 'someFile';
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetModuleUrl'));
        $oTestObject->expects($this->any())->method('fcpoGetModuleUrl')->will($this->returnValue('http://example.org/modules/'));

        $this->assertEquals('http://example.org/modules/out/src/css/someFile', $oTestObject->fcpoGetModuleCssPath($sMockFile));
    }
    
    /**
     * Testing fcpoGetAbsModuleTemplateFrontendPath for coverage
     */
    public function test_fcpoGetAbsModuleTemplateFrontendPath_Coverage() 
    {
        $sMockFile = 'someFile';
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetModulePath'));
        $oTestObject->expects($this->any())->method('fcpoGetModulePath')->will($this->returnValue('someValue/'));

        $this->assertEquals('someValue/application/views/frontend/tpl/someFile', $oTestObject->fcpoGetAbsModuleTemplateFrontendPath($sMockFile));
    }
    
    /**
     * Testing fcpoGetHostedPayoneJs for coverage
     */
    public function test_fcpoGetHostedPayoneJs_Coverage() 
    {
        $oTestObject = oxNew('fcPayOneViewConf');
        $this->assertEquals('https://secure.pay1.de/client-api/js/v1/payone_hosted_min.js', $oTestObject->fcpoGetHostedPayoneJs());
    }

    /**
     * Testing fcpoGetIframeMappings for coverage
     */
    public function test_fcpoGetIframeMappings_Coverage() 
    {
        $oTestObject = oxNew('fcPayOneViewConf');

        $aMockMappings = array('some', 'mapping');

        $oMockErrorMapping = $this->getMock('fcpoerrormapping', array('fcpoGetExistingMappings'));
        $oMockErrorMapping->expects($this->any())->method('fcpoGetExistingMappings')->will($this->returnValue($aMockMappings));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('getFactoryObject')->will($this->returnValue($oMockErrorMapping));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals($aMockMappings, $oTestObject->fcpoGetIframeMappings());
    }

    /**
     * Testing fcpoGetLangAbbrById for coverage
     */
    public function test_fcpoGetLangAbbrById_Coverage() 
    {
        $oTestObject = oxNew('fcPayOneViewConf');

        $oMockLang = $this->getMock('oxlang', array('getLanguageAbbr'));
        $oMockLang->expects($this->any())->method('getLanguageAbbr')->will($this->returnValue('someAbbr'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someAbbr', $oTestObject->fcpoGetLangAbbrById('someId'));
    }


    /**
     * Returns if amazonpay is active and though button can be displayed
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoCanDisplayAmazonPayButton_Coverage() {
        $this->assertTrue($this->_fcpoCanDisplayAmazonPayButton(true, 'someSellerId', 'someClientId'));
    }

    /**
     * Button is not displayed if the payment is inactive
     *
     * @return void
     */
    public function test_fcpoCanDisplayAmazonPayButton_Inactive() {
        $this->assertFalse($this->_fcpoCanDisplayAmazonPayButton(false, 'someSellerId', 'someClientId'));
    }

    /**
     * Button is not displayed without seller id
     *
     * @return void
     */
    public function test_fcpoCanDisplayAmazonPayButton_NoSellerId() {
        $this->assertFalse($this->_fcpoCanDisplayAmazonPayButton(true, '', 'someClientId'));
    }

    /**
     * Button is not displayed without client id
     *
     * @return void
     */
    public function test_fcpoCanDisplayAmazonPayButton_NoClientId() {
        $this->assertFalse($this->_fcpoCanDisplayAmazonPayButton(true, 'someSellerId', null));
    }

    /**
     * Calls fcpoCanDisplayAmazonPayButton with the given payment state and configuration
     *
     * @param bool $blActive
     * @param string|null $sSellerId
     * @param string|null $sClientId
     * @return bool
     */
    protected function _fcpoCanDisplayAmazonPayButton($blActive, $sSellerId, $sClientId) {
        fcpopaymenthelper::destroyInstance();

        $oPaymentHelper = $this->getMockBuilder(fcpopaymenthelper::class)->disableOriginalConstructor()->getMock();
        $oPaymentHelper->method('isPaymentMethodActive')->willReturn($blActive);

        UtilsObject::setClassInstance(fcpopaymenthelper::class, $oPaymentHelper);

        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $aConfig = array(
            'sFCPOAmazonPaySellerId' => $sSellerId,
            'sFCPOAmazonPayClientId' => $sClientId,
        );
        $oMockConfig->method('getConfigParam')->willReturnCallback(function ($sName) use ($aConfig) {
            return $aConfig[$sName];
        });

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->method('fcpoGetConfig')->willReturn($oMockConfig);

        $oTestObject = oxNew('fcPayOneViewConf');
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $blResult = $oTestObject->fcpoCanDisplayAmazonPayButton();

        UtilsObject::resetClassInstances();
        fcpopaymenthelper::destroyInstance();

        return $blResult;
    }

    /**
     * Testing fcpoGetAmazonWidgetsUrl for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonWidgetsUrl_Coverage() {
        fcpopaymenthelper::destroyInstance();

        $oTestObject = oxNew('fcPayOneViewConf');

        $oPaymentHelper = $this->getMockBuilder(fcpopaymenthelper::class)->disableOriginalConstructor()->getMock();
        $oPaymentHelper->method('isLiveMode')->willReturn(true);

        UtilsObject::setClassInstance(fcpopaymenthelper::class, $oPaymentHelper);

        $sExpect = 'https://static-eu.payments-amazon.com/OffAmazonPayments/eur/lpa/js/Widgets.js';

        $this->assertEquals($sExpect, $oTestObject->fcpoGetAmazonWidgetsUrl());

        UtilsObject::resetClassInstances();
        fcpopaymenthelper::destroyInstance();
    }

    /**
     * Testing fcpoGetAmazonPayClientId for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonPayClientId_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('someClientId'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someClientId', $oTestObject->fcpoGetAmazonPayClientId());
    }

    /**
     * Testing fcpoGetAmazonPaySellerId for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonPaySellerId_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('someSellerId'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someSellerId', $oTestObject->fcpoGetAmazonPaySellerId());
    }

    /**
     * Testing fcpoGetAmazonPayReferenceId or coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonPayReferenceId_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSessionVariable')->will($this->returnValue('someReferenceId'));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someReferenceId', $oTestObject->fcpoGetAmazonPayReferenceId());
    }

    /**
     * Testing fcpoGetAmazonPayButtonType for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonPayButtonType_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('someButtonType'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someButtonType', $oTestObject->fcpoGetAmazonPayButtonType());
    }

    /**
     * Testing fcpoGetAmazonPayButtonColor for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonPayButtonColor_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('someButtonColor'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someButtonColor', $oTestObject->fcpoGetAmazonPayButtonColor());
    }

    /**
     * Testing fcpoGetAmazonPayAddressWidgetIsReadOnly for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonPayAddressWidgetIsReadOnly_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSessionVariable')->will($this->returnValue(true));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(true, $oTestObject->fcpoGetAmazonPayAddressWidgetIsReadOnly());
    }

    /**
     * Testing fcpoGetAmazonRedirectUrl for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmazonRedirectUrl_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oMockConfig = $this->getMock('oxConfig', array('getSslShopUrl'));
        $oMockConfig->expects($this->any())->method('getSslShopUrl')->will($this->returnValue('http://www.someshop.de/'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sExpect = "https://www.someshop.de/index.php?cl=user&fnc=fcpoamazonloginreturn";

        $this->assertEquals($sExpect, $oTestObject->fcpoGetAmazonRedirectUrl());
    }

    /**
     * Testing fcpoAmazonLoginSessionActive for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoAmazonLoginSessionActive_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSessionVariable')->will($this->returnValue('someToken'));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(true, $oTestObject->fcpoAmazonLoginSessionActive());
    }

    /**
     * Testing fcpoGetActiveThemePath for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetActiveThemePath_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');

        $oMockTheme = $this->getMock('oxTheme', array('getActiveThemeId','getInfo'));
        $oMockTheme->expects($this->any())->method('getActiveThemeId')->will($this->returnValue('someInheritedThemeId'));
        $oMockTheme->expects($this->any())->method('getInfo')->will($this->returnValue('flow'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('getFactoryObject')->will($this->returnValue($oMockTheme));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('flow', $oTestObject->fcpoGetActiveThemePath());
    }

    /**
     * Testing fcpoAmazonEmailEncode for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoAmazonEmailEncode_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $sEmail = 'somedude@somemail.com';
        $sExpect = "fcpoamz_".$sEmail;

        $this->assertEquals($sExpect, $oTestObject->fcpoAmazonEmailEncode($sEmail));
    }

    /**
     * Testing fcpoAmazonEmailDecode for coverage
     *
     * @param void
     * @return void
     * @throw exception
     */
    public function test_fcpoAmazonEmailDecode_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $sEncodedEmail = 'fcpoamz_somedude@somemail.com';
        $sExpect  = 'somedude@somemail.com';

        $this->assertEquals($sExpect, $oTestObject->fcpoAmazonEmailDecode($sEncodedEmail));
    }

    /**
     * Testing fcpoIsAmazonAsyncMode for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoIsAmazonAsyncMode_Coverage() {
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('alwaysasync'));

        $oTestObject = $this->getMock('fcPayOneViewConf', array('getConfig'));
        $oTestObject->method('getConfig')->will($this->returnValue($oMockConfig));

        $this->assertEquals(true, $oTestObject->fcpoIsAmazonAsyncMode());
    }

    /**
     * Testing fcpoGetAmzPopup for setting popup
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmzPopup_SettingPopup() {
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('popup'));

        $oTestObject = $this->getMock('fcPayOneViewConf', array('getConfig', 'isSsl'));
        $oTestObject->method('getConfig')->will($this->returnValue($oMockConfig));
        $oTestObject->method('isSsl')->will($this->returnValue(true));

        $this->assertEquals('true', $oTestObject->fcpoGetAmzPopup());
    }

    /**
     * Testing fcpoGetAmzPopup for setting redirect
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmzPopup_SettingRedirect() {
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('redirect'));

        $oTestObject = $this->getMock('fcPayOneViewConf', array('getConfig','isSsl'));
        $oTestObject->method('getConfig')->will($this->returnValue($oMockConfig));
        $oTestObject->method('isSsl')->will($this->returnValue(true));

        $this->assertEquals('false', $oTestObject->fcpoGetAmzPopup());
    }

    /**
     * Testing fcpoGetAmzPopup for setting auto
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAmzPopup_SettingAuto() {
        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue('auto'));

        $oTestObject = $this->getMock('fcPayOneViewConf', array('getConfig','isSsl'));
        $oTestObject->method('getConfig')->will($this->returnValue($oMockConfig));
        $oTestObject->method('isSsl')->will($this->returnValue(true));

        $this->assertEquals('true', $oTestObject->fcpoGetAmzPopup());
    }

    /**
     * Testing fcpoGetCurrentAmzWidgetCount for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetCurrentAmzWidgetCount_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $iMockCount = 3;
        $this->invokeSetAttribute($oTestObject, '_iAmzWidgetIncludeCounter', $iMockCount);

        $this->assertEquals($iMockCount, $oTestObject->fcpoGetCurrentAmzWidgetCount());
    }

    /**
     * Testing fcpoSetCurrentAmazonButtonId for coverage
     */
    public function test_fcpoSetCurrentAmazonButtonId_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $this->assertEquals(null, $oTestObject->fcpoSetCurrentAmazonButtonId('someId'));
    }

    /**
     * Testing fcpoUserHasSalutation for coverage
     */
    public function test_fcpoUserHasSalutation_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');
        $oMockAddress = oxNew('oxAddress');
        $oMockAddress->oxaddress__oxsal = new oxField('MR');

        $oMockUser = $this->getMock('oxUser', array('getSelectedAddress'));
        $oMockUser
            ->expects($this->any())
            ->method('getSelectedAddress')
            ->will($this->returnValue($oMockAddress));
        $oMockUser->oxuser__oxsal = new oxField('MR');

        $oMockBasket = $this->getMock('oxBasket', array('getBasketUser'));
        $oMockBasket
            ->expects($this->any())
            ->method('getBasketUser')
            ->will($this->returnValue($oMockUser));


        $oMockSession = $this->getMock('oxSession', array('getBasket'));
        $oMockSession
            ->expects($this->any())
            ->method('getBasket')
            ->will($this->returnValue($oMockBasket));

        $oHelper =
            $this
                ->getMockBuilder('fcpohelper')
                ->disableOriginalConstructor()
                ->getMock();
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetSession')
            ->will($this->returnValue($oMockSession));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(true, $oTestObject->fcpoUserHasSalutation());
    }

    /**
     * Testing fcpoGetAllowIncludeAmazonWidgetUrl for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test_fcpoGetAllowIncludeAmazonWidgetUrl_Coverage() {
        $oTestObject = $this->getMock('fcPayOneViewConf', array('_fcpoGetExpectedButtonAmount'));
        $oTestObject->method('_fcpoGetExpectedButtonAmount')->will($this->returnValue(3));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSessionVariable')->will($this->returnValue(2));
        $oHelper->expects($this->any())->method('fcpoSetSessionVariable')->will($this->returnValue(null));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(true, $oTestObject->fcpoGetAllowIncludeAmazonWidgetUrl());
    }

    /**
     * Testing _fcpoGetExpectedButtonAmount for coverage
     *
     * @param void
     * @return void
     * @throws exception
     */
    public function test__fcpoGetExpectedButtonAmount_Coverage() {
        $oTestObject = oxNew('fcPayOneViewConf');

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetRequestParameter')->will($this->returnValue('basket'));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);
        $this->invokeSetAttribute($oTestObject, '_sCurrentAmazonButtonId', 'modalLoginWithAmazonMiniBasket');

        $this->assertEquals(4, $oTestObject->_fcpoGetExpectedButtonAmount());
    }

    public function testFcpoCanDisplayPayPalExpressV2Button()
    {
        fcpopaymenthelper::destroyInstance();

        $oPaymentHelper = $this->getMockBuilder(fcpopaymenthelper::class)->disableOriginalConstructor()->getMock();
        $oPaymentHelper->method('isPaymentMethodActive')->willReturn(true);

        UtilsObject::setClassInstance(fcpopaymenthelper::class, $oPaymentHelper);

        $oTestObject = oxNew('fcPayOneViewConf');
        $result = $oTestObject->fcpoCanDisplayPayPalExpressV2Button();

        $this->assertTrue($result);

        UtilsObject::resetClassInstances();
        fcpopaymenthelper::destroyInstance();
    }

    public function testFcpoGetPayPalExpressV2GetButtonId()
    {
        fcpopaypalhelper::destroyInstance();

        $expected = "fcpoPayPalExpressV2PayLaterPosi";

        $oPayPalHelper = $this->getMockBuilder(fcpopaypalhelper::class)->disableOriginalConstructor()->getMock();
        $oPayPalHelper->method('showBNPLButton')->willReturn(true);

        UtilsObject::setClassInstance(fcpopaypalhelper::class, $oPayPalHelper);

        $oTestObject = oxNew('fcPayOneViewConf');
        $result = $oTestObject->fcpoGetPayPalExpressV2GetButtonId("Posi");

        $this->assertEquals($expected, $result);

        UtilsObject::resetClassInstances();
        fcpopaypalhelper::destroyInstance();
    }

    public function testFcpoGetPayPalExpressV2Values()
    {
        fcpopaypalhelper::destroyInstance();

        $expected = "stringValue";

        $oPayPalHelper = $this->getMockBuilder(fcpopaypalhelper::class)->disableOriginalConstructor()->getMock();
        $oPayPalHelper->method('getJavascriptUrl')->willReturn($expected);
        $oPayPalHelper->method('getButtonColor')->willReturn($expected);
        $oPayPalHelper->method('getButtonShape')->willReturn($expected);

        UtilsObject::setClassInstance(fcpopaypalhelper::class, $oPayPalHelper);

        $oTestObject = oxNew('fcPayOneViewConf');

        $result = $oTestObject->fcpoGetPayPalExpressV2JavascriptUrl();
        $this->assertEquals($expected, $result);

        $result = $oTestObject->fcpoGetPayPalExpressButtonColor();
        $this->assertEquals($expected, $result);

        $result = $oTestObject->fcpoGetPayPalExpressButtonShape();
        $this->assertEquals($expected, $result);

        $result = $oTestObject->fcpoGetPayPalExpressV2JavascriptUrl();
        $this->assertEquals($expected, $result);

        UtilsObject::resetClassInstances();
        fcpopaypalhelper::destroyInstance();
    }

    public function testFcpoGetPayPalExpressSuccessUrl()
    {
        fcporedirecthelper::destroyInstance();

        $expected = "successUrl";

        $oRedirectHelper = $this->getMockBuilder(fcporedirecthelper::class)->disableOriginalConstructor()->getMock();
        $oRedirectHelper->expects($this->once())
            ->method('getSuccessUrl')
            ->with(false, 'fcpoHandlePayPalExpressV2', false, false, '')
            ->willReturn($expected);

        UtilsObject::setClassInstance(fcporedirecthelper::class, $oRedirectHelper);

        $oTestObject = oxNew('fcPayOneViewConf');
        $result = $oTestObject->fcpoGetPayPalExpressSuccessUrl();
        $this->assertEquals($expected, $result);

        UtilsObject::resetClassInstances();
        fcporedirecthelper::destroyInstance();
    }

    public function testFcpoGetPayoneSecureEnvironment()
    {
        fcpopaymenthelper::destroyInstance();

        $expected = 'p';

        $oPaymentHelper = $this->getMockBuilder(fcpopaymenthelper::class)->disableOriginalConstructor()->getMock();
        $oPaymentHelper->method('isLiveMode')->willReturn(true);

        UtilsObject::setClassInstance(fcpopaymenthelper::class, $oPaymentHelper);

        $oTestObject = oxNew('fcPayOneViewConf');
        $result = $oTestObject->fcpoGetPayoneSecureEnvironment('test');

        $this->assertEquals($expected, $result);

        UtilsObject::resetClassInstances();
        fcpopaymenthelper::destroyInstance();
    }

    /**
     * Data provider for testFcpoCertificateExists
     *
     * @return array
     */
    public function provideCertificateFilenames()
    {
        return array(
            'existing file' => array('merchant_id.pem', true),
            'missing file' => array('other_id.pem', false),
            'file in sub directory' => array('sub/merchant_id.pem', false),
            'other extension' => array('merchant_id.txt', false),
            'empty' => array('', false),
        );
    }

    /**
     * Testing fcpoCertificateExists only finds certificates inside the cert directory
     *
     * @dataProvider provideCertificateFilenames
     * @param string $sFilename
     * @param bool $blExpected
     */
    public function testFcpoCertificateExists($sFilename, $blExpected)
    {
        $sDataDir = sys_get_temp_dir() . '/fcpo_data_' . uniqid() . '/';
        mkdir($sDataDir . 'cert/sub', 0700, true);
        file_put_contents($sDataDir . 'cert/merchant_id.pem', 'someCertificate');
        file_put_contents($sDataDir . 'cert/merchant_id.txt', 'someText');
        file_put_contents($sDataDir . 'cert/sub/merchant_id.pem', 'someCertificate');

        $oMockConfig = $this->getMock('oxConfig', array('getConfigParam'));
        $oMockConfig->expects($this->any())->method('getConfigParam')->will($this->returnValue($sFilename));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));

        $oTestObject = $this->_getDataDirTestObject($sDataDir, $sDataDir . 'module');
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $blResult = $oTestObject->fcpoCertificateExists();

        $this->_removeDir($sDataDir);

        $this->assertSame($blExpected, $blResult);
    }

    /**
     * Returns view config with given data and module directory
     *
     * @param string $sDataDir
     * @param string $sModuleDir
     * @return fcPayOneViewConf
     */
    protected function _getDataDirTestObject($sDataDir, $sModuleDir)
    {
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetDataDirPath', 'getModulePath'));
        $oTestObject->expects($this->any())->method('fcpoGetDataDirPath')->will($this->returnValue($sDataDir));
        $oTestObject->expects($this->any())->method('getModulePath')->will($this->returnValue($sModuleDir));

        return $oTestObject;
    }

    /**
     * Removes the given directory with all its content
     *
     * @param string $sDir
     * @return void
     */
    protected function _removeDir($sDir)
    {
        $aEntries = array_diff(scandir($sDir), array('.', '..'));
        foreach ($aEntries as $sEntry) {
            $sPath = rtrim($sDir, '/') . '/' . $sEntry;
            if (is_dir($sPath)) {
                $this->_removeDir($sPath);
            } else {
                unlink($sPath);
            }
        }
        rmdir($sDir);
    }

    /**
     * Testing fcpoGetDataFilePath moves a file of an older module version into the data directory
     */
    public function testFcpoGetDataFilePath_FileOfModuleDirectoryMoved()
    {
        $sDataDir = sys_get_temp_dir() . '/fcpo_data_' . uniqid() . '/';
        $sModuleDir = $sDataDir . 'module';
        mkdir($sModuleDir . '/mandates', 0700, true);
        file_put_contents($sModuleDir . '/mandates/PO-123.pdf', 'someMandate');

        $oTestObject = $this->_getDataDirTestObject($sDataDir, $sModuleDir);
        $sPath = $oTestObject->fcpoGetDataFilePath('mandates', 'PO-123.pdf');

        $blMoved = is_file($sDataDir . 'mandates/PO-123.pdf') && !is_file($sModuleDir . '/mandates/PO-123.pdf');
        $sContent = is_file($sPath) ? file_get_contents($sPath) : '';
        $sMode = is_file($sPath) ? substr(sprintf('%o', fileperms($sPath)), -4) : '';

        $this->_removeDir($sDataDir);

        $this->assertEquals($sDataDir . 'mandates/PO-123.pdf', $sPath);
        $this->assertTrue($blMoved);
        $this->assertEquals('someMandate', $sContent);
        $this->assertEquals('0600', $sMode);
    }

    /**
     * Testing fcpoGetDataFilePath keeps an existing file of the data directory
     */
    public function testFcpoGetDataFilePath_FileOfDataDirectoryKept()
    {
        $sDataDir = sys_get_temp_dir() . '/fcpo_data_' . uniqid() . '/';
        $sModuleDir = $sDataDir . 'module';
        mkdir($sModuleDir . '/mandates', 0700, true);
        mkdir($sDataDir . 'mandates', 0700, true);
        file_put_contents($sModuleDir . '/mandates/PO-123.pdf', 'someOldMandate');
        file_put_contents($sDataDir . 'mandates/PO-123.pdf', 'someMandate');

        $oTestObject = $this->_getDataDirTestObject($sDataDir, $sModuleDir);
        $sPath = $oTestObject->fcpoGetDataFilePath('mandates', 'PO-123.pdf');
        $sContent = file_get_contents($sPath);

        $this->_removeDir($sDataDir);

        $this->assertEquals('someMandate', $sContent);
    }

    /**
     * Testing fcpoGetSecret creates the secret once and returns it afterwards
     */
    public function testFcpoGetSecret()
    {
        $sDataDir = sys_get_temp_dir() . '/fcpo_data_' . uniqid() . '/';

        $oTestObject = $this->_getDataDirTestObject($sDataDir, $sDataDir . 'module');
        $sSecret = $oTestObject->fcpoGetSecret();
        $sSecondSecret = $oTestObject->fcpoGetSecret();
        $sMode = substr(sprintf('%o', fileperms($sDataDir . 'secret')), -4);
        $aTmpFiles = glob($sDataDir . 'secret.*');

        $this->_removeDir($sDataDir);

        $this->assertEquals(64, strlen($sSecret));
        $this->assertEquals($sSecret, $sSecondSecret);
        $this->assertEquals('0600', $sMode);
        $this->assertEquals(array(), $aTmpFiles);
    }

    /**
     * Testing fcpoGetSecret returns an existing secret
     */
    public function testFcpoGetSecret_KeepsExistingSecret()
    {
        $sDataDir = sys_get_temp_dir() . '/fcpo_data_' . uniqid() . '/';
        mkdir($sDataDir, 0700);
        file_put_contents($sDataDir . 'secret', "someExistingSecret\n");

        $oTestObject = $this->_getDataDirTestObject($sDataDir, $sDataDir . 'module');
        $sSecret = $oTestObject->fcpoGetSecret();

        $this->_removeDir($sDataDir);

        $this->assertEquals('someExistingSecret', $sSecret);
    }

    /**
     * Testing fcpoGetSecret throws an exception if the secret cannot be created
     */
    public function testFcpoGetSecret_DirectoryNotWritable()
    {
        $sDataDir = sys_get_temp_dir() . '/fcpo_data_' . uniqid() . '/';
        mkdir($sDataDir, 0500);

        $oTestObject = $this->_getDataDirTestObject($sDataDir, $sDataDir . 'module');

        $sMessage = '';
        try {
            $oTestObject->fcpoGetSecret();
        } catch (Exception $oEx) {
            $sMessage = $oEx->getMessage();
        }

        chmod($sDataDir, 0700);
        $this->_removeDir($sDataDir);

        $this->assertStringContainsString('Could not create the file', $sMessage);
    }

    /**
     * Testing fcpoGetBNPLDeviceToken creates a random id once per session
     */
    public function testFcpoGetBNPLDeviceToken_GeneratesIdOncePerSession()
    {
        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSessionVariable')->with('fcpoBNPLDeviceId')->will($this->returnValue(null));
        $oHelper->expects($this->any())->method('fcpoGenerateUUIDv4')->will($this->returnValue('someUUID'));
        $oHelper->expects($this->once())->method('fcpoSetSessionVariable')->with('fcpoBNPLDeviceId', 'someUUID');
        $oHelper->expects($this->never())->method('fcpoGetSession');

        $oTestObject = oxNew('fcPayOneViewConf');
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('somePartner_someMerchant_someUUID', $oTestObject->fcpoGetBNPLDeviceToken('somePartner', 'someMerchant'));
    }

    /**
     * Testing fcpoGetBNPLDeviceToken uses the id from the session
     */
    public function testFcpoGetBNPLDeviceToken_UsesIdFromSession()
    {
        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSessionVariable')->with('fcpoBNPLDeviceId')->will($this->returnValue('storedUUID'));
        $oHelper->expects($this->never())->method('fcpoGenerateUUIDv4');
        $oHelper->expects($this->never())->method('fcpoSetSessionVariable');

        $oTestObject = oxNew('fcPayOneViewConf');
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('somePartner_someMerchant_storedUUID', $oTestObject->fcpoGetBNPLDeviceToken('somePartner', 'someMerchant'));
    }

    /**
     * Testing fcpoGetAmazonConfirmErrorUrl contains the session token for the logoff
     */
    public function testFcpoGetAmazonConfirmErrorUrl()
    {
        $oMockLang = $this->getMock('oxLang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someMessage'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));

        $oTestObject = $this->getMock('fcPayOneViewConf', array('getSessionChallengeToken'));
        $oTestObject->expects($this->any())->method('getSessionChallengeToken')->will($this->returnValue('someToken'));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sUrl = $oTestObject->fcpoGetAmazonConfirmErrorUrl();

        $this->assertStringContainsString('index.php?cl=basket&fcpoerror=someMessage&fcpoamzaction=logoff&stoken=someToken', $sUrl);
    }

    /**
     * Testing fcpoGetForwardToken depends on the status message
     */
    public function testFcpoGetForwardToken()
    {
        $oTestObject = $this->getMock('fcPayOneViewConf', array('fcpoGetSecret'));
        $oTestObject->expects($this->any())->method('fcpoGetSecret')->will($this->returnValue('someSecret'));

        $sToken = $oTestObject->fcpoGetForwardToken('someStatusmessageId');

        $this->assertEquals($sToken, $oTestObject->fcpoGetForwardToken('someStatusmessageId'));
        $this->assertNotEquals($sToken, $oTestObject->fcpoGetForwardToken('otherStatusmessageId'));
        $this->assertEquals(hash_hmac('sha256', 'statusforward:someStatusmessageId', 'someSecret'), $sToken);
    }
}
