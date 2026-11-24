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
 
class MockResultAjax
{

    public $EOF = false;
    public $fields = array('someValue','someValue','someValue','someValue','someValue');

    public function recordCount() 
    {
        return 1;
    }

    public function moveNext() 
    {
        $this->EOF = true;
    }

}

class Unit_fcPayOne_Application_Models_fcpayone_ajax extends OxidTestCase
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
     * Testing fcpoGetAmazonReferenceId for coverage
     */
    public function test_fcpoGetAmazonReferenceId_Coverage() {
        $oTestObject = $this->getMock('fcpayone_ajax', array(
            '_fcpoHandleGetOrderReferenceDetails',
            '_fcpoHandleSetOrderReferenceDetails',
        ));
        $oTestObject
            ->expects($this->any())
            ->method('_fcpoHandleGetOrderReferenceDetails')
            ->will($this->returnValue(null));
        $oTestObject
            ->expects($this->any())
            ->method('_fcpoHandleSetOrderReferenceDetails')
            ->will($this->returnValue(null));

        $oMockSession = $this->getMock('oxSession', array(
            'deleteVariable',
            'setVariable',
            'getVariable',
        ));
        $oMockSession
            ->expects($this->any())
            ->method('deleteVariable')
            ->will($this->returnValue(true));
        $oMockSession
            ->expects($this->any())
            ->method('setVariable')
            ->will($this->returnValue(true));
        $oMockSession
            ->expects($this->any())
            ->method('getVariable')
            ->will($this->returnValue('someSessionValue'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSession')->will($this->returnValue($oMockSession));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sMockJson = '{"some":"jsonparam"}';

        $this->assertEquals(null, $oTestObject->fcpoGetAmazonReferenceId($sMockJson));
    }

    /**
     * Testing _fcpoHandleSetOrderReferenceDetails for status ok
     */
    public function test__fcpoHandleSetOrderReferenceDetails_StatusOK() {
        $oTestObject = oxNew('fcpayone_ajax');

        $aMockResponse = array('status'=>'OK');

        $oMockRequest = $this->getMock('fcporequest', array(
            'sendRequestSetAmazonOrderReferenceDetails',
        ));
        $oMockRequest
            ->expects($this->any())
            ->method('sendRequestSetAmazonOrderReferenceDetails')
            ->will($this->returnValue($aMockResponse));

        $oMockUser = $this->getMock('oxUser', array('fcpoSetAmazonOrderReferenceDetailsResponse'));
        $oMockUser
            ->expects($this->any())
            ->method('fcpoSetAmazonOrderReferenceDetailsResponse')
            ->will($this->returnValue(null));

        $oMockUtils = $this->getMock('oxUtils', array('redirect'));
        $oMockUtils
            ->expects($this->any())
            ->method('redirect')
            ->will($this->returnValue(null));

        $oMockConfig = $this->getMock('oxConfig', array('getShopUrl'));
        $oMockConfig
            ->expects($this->any())
            ->method('getShopUrl')
            ->will($this->returnValue('https://www.someshop.com/'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetUtils')
            ->will($this->returnValue($oMockUtils));
        $oHelper
            ->expects($this->any())
            ->method('getFactoryObject')
            ->will($this->onConsecutiveCalls($oMockRequest,$oMockUser));
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetConfig')
            ->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(
            null,
            $oTestObject->_fcpoHandleSetOrderReferenceDetails('someReferenceId','someAccessToken')
        );
    }

    /**
     * Testing _fcpoHandleSetOrderReferenceDetails for status error
     */
    public function test__fcpoHandleSetOrderReferenceDetails_StatusError() {
        $oTestObject = oxNew('fcpayone_ajax');

        $aMockResponse = array('status'=>'ERROR');

        $oMockRequest = $this->getMock('fcporequest', array(
            'sendRequestSetAmazonOrderReferenceDetails',
        ));
        $oMockRequest
            ->expects($this->any())
            ->method('sendRequestSetAmazonOrderReferenceDetails')
            ->will($this->returnValue($aMockResponse));

        $oMockUser = $this->getMock('oxUser', array('fcpoSetAmazonOrderReferenceDetailsResponse'));
        $oMockUser
            ->expects($this->any())
            ->method('fcpoSetAmazonOrderReferenceDetailsResponse')
            ->will($this->returnValue(null));

        $oMockUtils = $this->getMock('oxUtils', array('redirect'));
        $oMockUtils
            ->expects($this->any())
            ->method('redirect')
            ->will($this->returnValue(null));

        $oMockConfig = $this->getMock('oxConfig', array('getShopUrl'));
        $oMockConfig
            ->expects($this->any())
            ->method('getShopUrl')
            ->will($this->returnValue('https://www.someshop.com/'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetUtils')
            ->will($this->returnValue($oMockUtils));
        $oHelper
            ->expects($this->any())
            ->method('getFactoryObject')
            ->will($this->onConsecutiveCalls($oMockRequest,$oMockUser));
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetConfig')
            ->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(
            null,
            $oTestObject->_fcpoHandleSetOrderReferenceDetails('someReferenceId','someAccessToken')
        );
    }

    /**
     * Testing _fcpoHandleGetOrderReferenceDetails for status OK
     */
    public function test__fcpoHandleGetOrderReferenceDetails_StatusOK() {
        $oTestObject = oxNew('fcpayone_ajax');

        $aMockResponse = array('status'=>'OK');

        $oMockRequest = $this->getMock('fcporequest', array(
            'sendRequestGetAmazonOrderReferenceDetails',
        ));
        $oMockRequest
            ->expects($this->any())
            ->method('sendRequestGetAmazonOrderReferenceDetails')
            ->will($this->returnValue($aMockResponse));

        $oMockUtils = $this->getMock('oxUtils', array('redirect'));
        $oMockUtils
            ->expects($this->any())
            ->method('redirect')
            ->will($this->returnValue(null));

        $oMockConfig = $this->getMock('oxConfig', array('getShopUrl'));
        $oMockConfig
            ->expects($this->any())
            ->method('getShopUrl')
            ->will($this->returnValue('https://www.someshop.com/'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetUtils')
            ->will($this->returnValue($oMockUtils));
        $oHelper
            ->expects($this->any())
            ->method('getFactoryObject')
            ->will($this->returnValue($oMockRequest));
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetConfig')
            ->will($this->returnValue($oMockConfig));
        $oHelper
            ->expects($this->any())
            ->method('fcpoDeleteSessionVariable')
            ->will($this->returnValue(null));
        $oHelper
            ->expects($this->any())
            ->method('fcpoSetSessionVariable')
            ->will($this->returnValue(null));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(
            null,
            $oTestObject->_fcpoHandleGetOrderReferenceDetails('someReferenceId','someAccessToken')
        );
    }

    /**
     * Testing _fcpoHandleGetOrderReferenceDetails for status error
     */
    public function test__fcpoHandleGetOrderReferenceDetails_StatusError() {
        $oTestObject = oxNew('fcpayone_ajax');

        $aMockResponse = array('status'=>'ERROR');

        $oMockRequest = $this->getMock('fcporequest', array(
            'sendRequestSetAmazonOrderReferenceDetails',
        ));

        $oMockUtils = $this->getMock('oxUtils', array('redirect'));
        $oMockUtils
            ->expects($this->any())
            ->method('redirect')
            ->will($this->returnValue(null));

        $oMockConfig = $this->getMock('oxConfig', array('getShopUrl'));
        $oMockConfig
            ->expects($this->any())
            ->method('getShopUrl')
            ->will($this->returnValue('https://www.someshop.com/'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetUtils')
            ->will($this->returnValue($oMockUtils));
        $oHelper
            ->expects($this->any())
            ->method('getFactoryObject')
            ->will($this->returnValue($oMockRequest));
        $oHelper
            ->expects($this->any())
            ->method('fcpoGetConfig')
            ->will($this->returnValue($oMockConfig));
        $oHelper
            ->expects($this->any())
            ->method('fcpoDeleteSessionVariable')
            ->will($this->returnValue(null));
        $oHelper
            ->expects($this->any())
            ->method('fcpoSetSessionVariable')
            ->will($this->returnValue(null));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(
            null,
            $oTestObject->_fcpoHandleGetOrderReferenceDetails('someReferenceId','someAccessToken')
        );
    }

    /**
     * Testing fcpoTriggerPrecheck for coverage
     */
    public function test_fcpoTriggerPrecheck_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $oMockPayment = $this->getMock('payment', array('setPayolutionAjaxParams', 'fcpoPayolutionPreCheck'));
        $oMockPayment->expects($this->any())->method('setPayolutionAjaxParams')->will($this->returnValue(null));
        $oMockPayment->expects($this->any())->method('fcpoPayolutionPreCheck')->will($this->returnValue(true));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('getFactoryObject')->will($this->returnValue($oMockPayment));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('SUCCESS', $oTestObject->fcpoTriggerPrecheck('someId', 'someJson'));
    }

    /**
     * Testing fcpoTriggerInstallmentCalculation coverage
     */
    public function test_fcpoTriggerInstallmentCalculation_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $oMockPayment = $this->getMock('payment', array(
            'fcpoPerformInstallmentCalculation',
            'fcpoGetInstallments'
        ));
        $oMockPayment
            ->expects($this->any())
            ->method('fcpoPerformInstallmentCalculation')
            ->will($this->returnValue(null));
        $oMockPayment
            ->expects($this->any())
            ->method('fcpoGetInstallments')
            ->will($this->returnValue(array('someResult')));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper
            ->expects($this->any())
            ->method('getFactoryObject')
            ->will($this->returnValue($oMockPayment));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals(array('someResult'), $oTestObject->fcpoTriggerInstallmentCalculation('somePaymentId'));
    }

    /**
     * Testing fcpoParseCalculation2Html coverage
     */
    public function test_fcpoParseCalculation2Html_Coverage() 
    {
        $aMockCalculation = array(
            'someIndex' => array(
                'Months' => array(
                    'someMonth' => array('rateDetails'),
                ),
            ),
        );

        $oTestObject = $this->getMock(
            'fcpayone_ajax', array(
            '_fcpoGetInsterestHiddenFields',
            '_fcpoGetInsterestRadio',
            '_fcpoGetInsterestLabel',
            '_fcpoGetInsterestMonthDetail',
            '_fcpoGetLightView',
            )
        );
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestHiddenFields')->will($this->returnValue('someValue'));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestRadio')->will($this->returnValue('someValue'));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestLabel')->will($this->returnValue('someValue'));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestMonthDetail')->will($this->returnValue('someValue'));
        $oTestObject->expects($this->any())->method('_fcpoGetLightView')->will($this->returnValue('someValue'));

        $oMockLang = $this->getMock('oxlang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someTranslation'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $sExpect = $oTestObject->fcpoParseCalculation2Html($aMockCalculation);

        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing _fcpoGetLightView for coverage
     */
    public function test__fcpoGetLightView_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $sResponse = $sExpect = $oTestObject->_fcpoGetLightView();
        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing fcpoReturnErrorMessage for coverage
     */
    public function test_fcpoReturnErrorMessage_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $oMockConfig = $this->getMock('oxconfig', array('isUtf'));
        $oMockConfig->expects($this->any())->method('isUtf')->will($this->returnValue(false));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $sExpect = $oTestObject->fcpoReturnErrorMessage('someMessage');
        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing _fcpoGetInsterestHiddenFields for coverage
     */
    public function test__fcpoGetInsterestHiddenFields_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $aMockInstallment = array(
            'Amount'=>'someAmount',
            'Duration'=>'someDuration',
            'EffectiveInterestRate'=>'someRate',
            'InterestRate'=>'someInterest',
            'TotalAmount'=>'someTotal',
        );

        $sResponse = $sExpect = $oTestObject->_fcpoGetInsterestHiddenFields('someKey', $aMockInstallment);
        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing _fcpoGetInsterestMonthDetail for coverage
     */
    public function test__fcpoGetInsterestMonthDetail_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $aMockRatesDetail = array(
            'Due'=>'someDue',
            'Amount'=>'someAmount',
            'Currency'=>'someCurrency',
        );

        $oMockLang = $this->getMock('oxlang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someTranslation'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $sExpect = $oTestObject->_fcpoGetInsterestMonthDetail('someMonth', $aMockRatesDetail);
        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing _fcpoGetInsterestRadio for coverage
     */
    public function test__fcpoGetInsterestRadio_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');

        $sResponse = $sExpect = $oTestObject->_fcpoGetInsterestRadio('someKey', array());
        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing _fcpoGetInsterestRadio for coverage
     */
    public function test__fcpoGetInsterestLabel_Coverage() 
    {
        $oTestObject = $this->getMock('fcpayone_ajax', array('_fcpoGetInsterestCaption'));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestCaption')->will($this->returnValue('someCaption'));

        $sResponse = $sExpect = $oTestObject->_fcpoGetInsterestLabel('someKey', array());
        $this->assertEquals($sExpect, $sResponse);
    }

    /**
     * Testing _fcpoGetInsterestCaption for coverage
     */
    public function test__fcpoGetInsterestCaption_Coverage() 
    {
        $oTestObject = oxNew('fcpayone_ajax');
        $aMockInstallment = array(
            'Duration'=>'someDuration',
            'Amount'=>'someAmount',
            'Currency'=>'someCurrency',
        );

        $oMockLang = $this->getMock('oxlang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someTranslation'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $sExpect = $oTestObject->_fcpoGetInsterestCaption($aMockInstallment);
        $this->assertEquals($sExpect, $sResponse);
    }

    public function testFcpoStartPayPalExpress()
    {
        $oTestObject = oxNew('fcpayone_ajax');

        $aResponse = [
            'status' => 'REDIRECT',
            'workorderid' => '4711',
            'add_paydata[orderId]' => '47110815',
        ];

        $oRequest = $this->getMockBuilder(fcpoRequest::class)->disableOriginalConstructor()->getMock();
        $oRequest->method('sendRequestGenericPayment')->willReturn($aResponse);
        
        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->method('getFactoryObject')->willReturn($oRequest);
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResult = $oTestObject->fcpoStartPayPalExpress();

        $this->assertStringContainsString('47110815', $sResult);
    }

    public function testFcpoStartPayPalExpressError()
    {
        $oTestObject = oxNew('fcpayone_ajax');

        $aResponse = [
            'status' => 'ERROR',
            'customermessage' => 'ERRORTEST',
        ];

        $oRequest = $this->getMockBuilder(fcpoRequest::class)->disableOriginalConstructor()->getMock();
        $oRequest->method('sendRequestGenericPayment')->willReturn($aResponse);

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->method('getFactoryObject')->willReturn($oRequest);
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResult = $oTestObject->fcpoStartPayPalExpress();

        $this->assertStringContainsString('ERRORTEST', $sResult);
    }

    /**
     * Data provider for test__fcpoIsValidAplValidationUrl
     *
     * @return array
     */
    public function provideAplValidationUrls()
    {
        return array(
            'apple gateway' => array('https://apple-pay-gateway.apple.com/paymentservices/startSession', true),
            'apple gateway china' => array('https://cn-apple-pay-gateway.apple.com/paymentservices/paymentSession', true),
            'apple domain' => array('https://apple.com/', true),
            'uppercase' => array('HTTPS://APPLE-PAY-GATEWAY.APPLE.COM/paymentservices/startSession', true),
            'http' => array('http://apple-pay-gateway.apple.com/paymentservices/startSession', false),
            'ftp' => array('ftp://apple-pay-gateway.apple.com/paymentservices/startSession', false),
            'other host' => array('https://www.example.com/paymentservices/startSession', false),
            'apple as subdomain' => array('https://apple.com.example.com/', false),
            'apple as suffix' => array('https://notapple.com/', false),
            'with user' => array('https://user:pass@apple-pay-gateway.apple.com/', false),
            'with port' => array('https://apple-pay-gateway.apple.com:8443/', false),
            'without host' => array('/paymentservices/startSession', false),
            'empty' => array('', false),
            'null' => array(null, false),
            'array' => array(array('https://apple-pay-gateway.apple.com/'), false),
        );
    }

    /**
     * Testing _fcpoIsValidAplValidationUrl with different urls
     *
     * @dataProvider provideAplValidationUrls
     * @param mixed $mUrl
     * @param bool $blExpected
     */
    public function test__fcpoIsValidAplValidationUrl($mUrl, $blExpected)
    {
        $oTestObject = oxNew('fcpayone_ajax');

        $this->assertSame($blExpected, $this->invokeMethod($oTestObject, '_fcpoIsValidAplValidationUrl', array($mUrl)));
    }

    /**
     * Testing fcpoAplCreateSession returns an error without further details if the validation url is not accepted
     */
    public function test_fcpoAplCreateSession_ValidationUrlNotAccepted()
    {
        $_SERVER['SERVER_NAME'] = 'shop.example.com';
        $oTestObject = oxNew('fcpayone_ajax');

        $oMockLang = $this->getMock('oxlang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someTranslation'));

        $oMockViewConfig = $this->getMock('oxviewconfig', array('fcpoGetCertDirPath'));
        $oMockViewConfig->expects($this->any())->method('fcpoGetCertDirPath')->will($this->returnValue('/some/cert/dir/'));

        $oMockConfig = $this->getMock('oxconfig', array('getConfigParam'));
        $oMockConfig->expects($this->never())->method('getConfigParam');

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $oHelper->expects($this->any())->method('fcpoGetViewConfig')->will($this->returnValue($oMockViewConfig));
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $oTestObject->fcpoAplCreateSession(json_encode(array('validationUrl' => 'https://www.example.com/paymentservices/startSession')));

        $this->assertSame(
            array('status' => 'ERROR', 'message' => 'someTranslation'),
            json_decode($sResponse, true)
        );

        // the rejected url is logged, remove the entry so the test framework does not report it
        $this->assertStringContainsString('invalid validation url', $this->exceptionLogHelper->getExceptionLogFileContent());
        $this->exceptionLogHelper->clearExceptionLogFile();
    }

    /**
     * Testing fcpoTriggerKlarnaSessionStart does not send a request without valid session token
     */
    public function test_fcpoTriggerKlarnaSessionStart_SessionTokenNotValid()
    {
        $oTestObject = $this->getMock('fcpayone_ajax', array('_fcpoUpdateUser'));
        $oTestObject->expects($this->never())->method('_fcpoUpdateUser');

        $oMockSession = $this->getMock('oxSession', array('checkSessionChallenge'));
        $oMockSession->expects($this->any())->method('checkSessionChallenge')->will($this->returnValue(false));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSession')->will($this->returnValue($oMockSession));
        $oHelper->expects($this->never())->method('getFactoryObject');
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        // header() can not be sent in CLI after output has started
        @$oTestObject->fcpoTriggerKlarnaSessionStart('fcpoklarna_invoice', '{}');
    }

    /**
     * Testing fcpoTriggerKlarnaSessionStart sends the request with valid session token
     */
    public function test_fcpoTriggerKlarnaSessionStart_SessionTokenValid()
    {
        $oTestObject = $this->getMock('fcpayone_ajax', array('_fcpoUpdateUser', '_fcpoSetKlarnaSessionParams'));
        $oTestObject->expects($this->once())->method('_fcpoUpdateUser');

        $oMockSession = $this->getMock('oxSession', array('checkSessionChallenge'));
        $oMockSession->expects($this->any())->method('checkSessionChallenge')->will($this->returnValue(true));

        $oMockRequest = $this->getMock('fcporequest', array('sendRequestKlarnaStartSession'));
        $oMockRequest
            ->expects($this->once())
            ->method('sendRequestKlarnaStartSession')
            ->will($this->returnValue(array('status' => 'OK', 'add_paydata[client_token]' => 'someToken')));

        $oMockParamsParser = $this->getMock('fcpoparamsparser', array('fcpoGetKlarnaWidgetJS'));
        $oMockParamsParser->expects($this->any())->method('fcpoGetKlarnaWidgetJS')->will($this->returnValue('someWidgetJs'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSession')->will($this->returnValue($oMockSession));
        $oHelper
            ->expects($this->any())
            ->method('getFactoryObject')
            ->will($this->returnValueMap(array(
                array('fcporequest', $oMockRequest),
                array('fcpoparamsparser', $oMockParamsParser),
            )));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('someWidgetJs', $oTestObject->fcpoTriggerKlarnaSessionStart('fcpoklarna_invoice', '{}'));
    }

    /**
     * Testing fcpoParseCalculation2Html passes the credit information url as encoded parameter
     */
    public function test_fcpoParseCalculation2Html_CreditInformationUrl()
    {
        $aMockCalculation = array(
            'someIndex' => array(
                'Months' => array(
                    'someMonth' => array('rateDetails'),
                ),
                'StandardCreditInformationUrl' => 'https://payment.example.com/draft?trxId=123&type=pdf',
            ),
        );

        $oTestObject = $this->getMock(
            'fcpayone_ajax', array(
            '_fcpoGetInsterestHiddenFields',
            '_fcpoGetInsterestRadio',
            '_fcpoGetInsterestLabel',
            '_fcpoGetInsterestMonthDetail',
            '_fcpoGetLightView',
            )
        );
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestHiddenFields')->will($this->returnValue(''));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestRadio')->will($this->returnValue(''));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestLabel')->will($this->returnValue(''));
        $oTestObject->expects($this->any())->method('_fcpoGetInsterestMonthDetail')->will($this->returnValue(''));
        $oTestObject->expects($this->any())->method('_fcpoGetLightView')->will($this->returnArgument(0));

        $oMockLang = $this->getMock('oxlang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someTranslation'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $oTestObject->fcpoParseCalculation2Html($aMockCalculation);

        $this->assertStringContainsString(
            'fcpopopup_content.php?resource=UnzerStandardCreditInformation&loadurl=' . urlencode('https://payment.example.com/draft?trxId=123&type=pdf'),
            $sResponse
        );
        $this->assertStringNotContainsString('login=', $sResponse);
    }

    /**
     * Testing fcpoRatepayCalculation passes duration and installment as numbers
     */
    public function test_fcpoRatepayCalculation_NumericValues()
    {
        $oMockRatePay = $this->getMock('fcporatepay', array('fcpoGetProfileData'));
        $oMockRatePay->expects($this->any())->method('fcpoGetProfileData')->will($this->returnValue(array('OXPAYMENTID' => 'fcporp_installment')));
        \OxidEsales\Eshop\Core\UtilsObject::setClassInstance('fcporatepay', $oMockRatePay);

        $aMockResponse = array(
            'status' => 'OK',
            'add_paydata[annual-percentage-rate]' => '1',
            'add_paydata[interest-amount]' => '1',
            'add_paydata[amount]' => '100',
            'add_paydata[number-of-rates]' => '3',
            'add_paydata[rate]' => '34',
            'add_paydata[payment-firstday]' => '28',
            'add_paydata[interest-rate]' => '1',
            'add_paydata[monthly-debit-interest]' => '1',
            'add_paydata[last-rate]' => '34',
            'add_paydata[service-charge]' => '0',
            'add_paydata[total-amount]' => '102',
        );

        $oMockRequest = $this->getMock('fcporequest', array('sendRequestRatepayCalculation'));
        $oMockRequest
            ->expects($this->exactly(2))
            ->method('sendRequestRatepayCalculation')
            ->withConsecutive(
                array('calculation-by-time', $this->callback(function ($aData) {
                    return $aData['duration'] === 12;
                })),
                array('calculation-by-rate', $this->callback(function ($aData) {
                    return $aData['installment'] === 25.5;
                }))
            )
            ->will($this->returnValue($aMockResponse));

        $oTestObject = $this->getMock('fcpayone_ajax', array('_generateTranslatedResultCode', '_parseRatepayRateDetails'));
        $oTestObject->expects($this->any())->method('_generateTranslatedResultCode')->will($this->returnValue('someCode'));
        $oTestObject->expects($this->any())->method('_parseRatepayRateDetails')->will($this->returnValue('someHtml'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('getFactoryObject')->will($this->returnValue($oMockRequest));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $oTestObject->fcpoRatepayCalculation(json_encode(array(
            'sPaymentMethodOxid' => 'someOxid',
            'sMode' => 'runtime',
            'iMonth' => '12 months',
        )));
        $oTestObject->fcpoRatepayCalculation(json_encode(array(
            'sPaymentMethodOxid' => 'someOxid',
            'sMode' => 'rate',
            'iInstallment' => '25.5',
        )));

        \OxidEsales\Eshop\Core\UtilsObject::resetClassInstances();
    }

    /**
     * Testing fcpoAplCreateSession returns an error if the stored key filename is not usable
     */
    public function test_fcpoAplCreateSession_KeyFilenameNotAccepted()
    {
        $_SERVER['SERVER_NAME'] = 'shop.example.com';
        $oTestObject = oxNew('fcpayone_ajax');

        $oMockLang = $this->getMock('oxlang', array('translateString'));
        $oMockLang->expects($this->any())->method('translateString')->will($this->returnValue('someTranslation'));

        $oMockViewConfig = $this->getMock('fcPayOneViewConf', array('fcpoGetCertDirPath'));
        $oMockViewConfig->expects($this->any())->method('fcpoGetCertDirPath')->will($this->returnValue('/some/cert/dir/'));

        $oMockConfig = $this->getMock('oxconfig', array('getConfigParam'));
        $oMockConfig
            ->expects($this->any())
            ->method('getConfigParam')
            ->will($this->returnCallback(function ($sName) {
                $aConfig = array(
                    'sFCPOAplMerchantId' => 'someMerchantId',
                    'sFCPOAplCertificate' => 'merchant_id.pem',
                    'sFCPOAplKey' => 'keys/merchant_id.key',
                    'sFCPOAplPassword' => 'somePassword',
                );
                return isset($aConfig[$sName]) ? $aConfig[$sName] : null;
            }));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetLang')->will($this->returnValue($oMockLang));
        $oHelper->expects($this->any())->method('fcpoGetViewConfig')->will($this->returnValue($oMockViewConfig));
        $oHelper->expects($this->any())->method('fcpoGetConfig')->will($this->returnValue($oMockConfig));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $sResponse = $oTestObject->fcpoAplCreateSession(json_encode(array(
            'validationUrl' => 'https://apple-pay-gateway.apple.com/paymentservices/startSession'
        )));

        $this->assertSame(
            array('status' => 'ERROR', 'message' => 'someTranslation'),
            json_decode($sResponse, true)
        );

        // the stored filename is logged, remove the entry so the test framework does not report it
        $this->assertStringContainsString('invalid certificate or key filename', $this->exceptionLogHelper->getExceptionLogFileContent());
        $this->exceptionLogHelper->clearExceptionLogFile();
    }

    /**
     * Returns fcpayone_ajax with given basket user
     *
     * @param object|null $oUser
     * @return fcpayone_ajax
     */
    protected function _getUpdateUserTestObject($oUser)
    {
        $oMockBasket = $this->getMock('oxBasket', array('getUser'));
        $oMockBasket->expects($this->any())->method('getUser')->will($this->returnValue($oUser));

        $oMockSession = $this->getMock('oxSession', array('getBasket'));
        $oMockSession->expects($this->any())->method('getBasket')->will($this->returnValue($oMockBasket));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSession')->will($this->returnValue($oMockSession));

        $oTestObject = oxNew('fcpayone_ajax');
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        return $oTestObject;
    }

    /**
     * Testing _fcpoUpdateUser only updates the given fields
     */
    public function test__fcpoUpdateUser_GivenFields()
    {
        $oMockUser = $this->getMock('oxUser', array('save'));
        $oMockUser->expects($this->once())->method('save');
        $oMockUser->oxuser__oxbirthdate = new oxField('1980-01-01');
        $oMockUser->oxuser__oxfon = new oxField('0123 456');
        $oMockUser->oxuser__fcpopersonalid = new oxField('someId');

        $oTestObject = $this->_getUpdateUserTestObject($oMockUser);
        $oTestObject->_fcpoUpdateUser(json_encode(array(
            'telephone' => '0170 "123"',
            'personalid' => 'undefined',
        )));

        $this->assertEquals('1980-01-01', $oMockUser->oxuser__oxbirthdate->value);
        $this->assertEquals('0170 "123"', $oMockUser->oxuser__oxfon->rawValue);
        $this->assertEquals('someId', $oMockUser->oxuser__fcpopersonalid->value);
    }

    /**
     * Testing _fcpoUpdateUser keeps the user data if the params can not be read
     */
    public function test__fcpoUpdateUser_ParamsNotReadable()
    {
        $oMockUser = $this->getMock('oxUser', array('save'));
        $oMockUser->expects($this->never())->method('save');
        $oMockUser->oxuser__oxfon = new oxField('0123 456');

        $oTestObject = $this->_getUpdateUserTestObject($oMockUser);
        $oTestObject->_fcpoUpdateUser('{"telephone":"0170 "123""}');

        $this->assertEquals('0123 456', $oMockUser->oxuser__oxfon->value);
    }

    /**
     * Testing _fcpoUpdateUser without basket user
     */
    public function test__fcpoUpdateUser_NoUser()
    {
        $oTestObject = $this->_getUpdateUserTestObject(null);

        $this->assertNull($oTestObject->_fcpoUpdateUser(json_encode(array('telephone' => '0170 123'))));
    }
}
