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

class Unit_fcPayOne_Lib_fcpoparamsparser extends OxidTestCase
{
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
     * Returns params parser with mocked parameter sources
     *
     * @param array $aCustomer
     * @return fcpoparamsparser
     */
    protected function _getTestObject($aCustomer = array())
    {
        $oTestObject = $this->getMock(
            'fcpoparamsparser',
            array(
                '_fcpoGetKlarnaCustomerParams',
                '_fcpoGetKlarnaBillingParams',
                '_fcpoGetKlarnaShippingParams',
                '_fcpoGetKlarnaPurchaseParams',
                '_fcpoGetKlarnaOrderlinesParams',
                '_fcpoGetKlarnaOrderParams',
                '_fcpoGetKlarnaWidgetPath',
            )
        );
        $oTestObject->expects($this->any())->method('_fcpoGetKlarnaCustomerParams')->will($this->returnValue($aCustomer));
        $oTestObject->expects($this->any())->method('_fcpoGetKlarnaBillingParams')->will($this->returnValue(array()));
        $oTestObject->expects($this->any())->method('_fcpoGetKlarnaShippingParams')->will($this->returnValue(array()));
        $oTestObject->expects($this->any())->method('_fcpoGetKlarnaPurchaseParams')->will($this->returnValue(array()));
        $oTestObject->expects($this->any())->method('_fcpoGetKlarnaOrderlinesParams')->will($this->returnValue(array()));
        $oTestObject->expects($this->any())->method('_fcpoGetKlarnaOrderParams')->will($this->returnValue(array()));
        $oTestObject
            ->expects($this->any())
            ->method('_fcpoGetKlarnaWidgetPath')
            ->will($this->returnValue(__DIR__ . '/../../../../out/snippets/fcpoKlarnaWidget.txt'));

        $oUser = oxNew('oxUser');
        $oUser->oxuser__oxcompany = new oxField('');

        $oMockBasket = $this->getMock('oxBasket', array('getUser'));
        $oMockBasket->expects($this->any())->method('getUser')->will($this->returnValue($oUser));

        $oMockSession = $this->getMock('oxSession', array('getBasket'));
        $oMockSession->expects($this->any())->method('getBasket')->will($this->returnValue($oMockBasket));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->expects($this->any())->method('fcpoGetSession')->will($this->returnValue($oMockSession));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        return $oTestObject;
    }

    /**
     * Testing fcpoGetKlarnaWidgetJS with valid container id and payment category
     */
    public function test_fcpoGetKlarnaWidgetJS_ValidParams()
    {
        $oTestObject = $this->_getTestObject();

        $sParamsJson = json_encode(array(
            'payment_container_id' => 'klarna_pay_later_container',
            'payment_category' => 'pay_later',
        ));
        $sResult = $oTestObject->fcpoGetKlarnaWidgetJS('someToken', $sParamsJson);

        $this->assertStringContainsString("container: '#klarna_pay_later_container'", $sResult);
        $this->assertStringContainsString("payment_method_category: 'pay_later'", $sResult);
        $this->assertStringContainsString('client_token: "someToken"', $sResult);
    }

    /**
     * Testing fcpoGetKlarnaWidgetJS with unknown container id and payment category
     */
    public function test_fcpoGetKlarnaWidgetJS_UnknownParams()
    {
        $oTestObject = $this->_getTestObject();

        $sParamsJson = json_encode(array(
            'payment_container_id' => 'some container',
            'payment_category' => 'pay_somehow',
        ));
        $sResult = $oTestObject->fcpoGetKlarnaWidgetJS('someToken', $sParamsJson);

        $this->assertStringContainsString("container: '#klarna_widget_combined_container'", $sResult);
        $this->assertStringContainsString("payment_method_category: ''", $sResult);
        $this->assertStringNotContainsString('some container', $sResult);
        $this->assertStringNotContainsString('pay_somehow', $sResult);
    }

    /**
     * Testing fcpoGetKlarnaWidgetJS keeps customer values inside the JS strings
     */
    public function test_fcpoGetKlarnaWidgetJS_CustomerValuesEncoded()
    {
        $oTestObject = $this->_getTestObject(array(
            'name' => "O'Neil & Sons \"Ltd\" <Shop>",
            'city' => 'Münster',
        ));

        $sResult = $oTestObject->fcpoGetKlarnaWidgetJS('someToken', '{}');

        $this->assertStringContainsString('O\u0027Neil \u0026 Sons \u0022Ltd\u0022 \u003CShop\u003E', $sResult);
        $this->assertStringContainsString('Münster', $sResult);
    }
}
