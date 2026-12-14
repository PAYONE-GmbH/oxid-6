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

class Unit_fcPayOne_Lib_fcporeleasechecker extends OxidTestCase
{
    /**
     * Set protected/private attribute value
     *
     * @param object $object
     * @param string $propertyName
     * @param mixed  $value
     */
    public function invokeSetAttribute(&$object, $propertyName, $value)
    {
        $reflection = new \ReflectionClass(get_class($object));
        $property = $reflection->getProperty($propertyName);
        $property->setAccessible(true);
        $property->setValue($object, $value);
    }

    public function test_fcpoParseLatestVersion_PicksHighestSemverTag()
    {
        $oTestObject = oxNew('fcporeleasechecker');
        $sResponse = json_encode(array(
            array('name' => 'v1.9.0'),
            array('name' => 'v1.14.0'),
            array('name' => 'v1.10.2'),
            array('name' => 'v2.0.0-beta'),
            array('name' => 'some-branch-tag'),
        ));

        $this->assertEquals('1.14.0', $oTestObject->fcpoParseLatestVersion($sResponse));
    }

    public function test_fcpoParseLatestVersion_InvalidResponse()
    {
        $oTestObject = oxNew('fcporeleasechecker');

        $this->assertNull($oTestObject->fcpoParseLatestVersion('not json'));
        $this->assertNull($oTestObject->fcpoParseLatestVersion('{"message":"API rate limit exceeded"}'));
    }

    public function test_fcpoGetNewerVersion_NewerAvailable()
    {
        $oTestObject = $this->getMock('fcporeleasechecker', array('fcpoGetLatestVersion'));
        $oTestObject->method('fcpoGetLatestVersion')->will($this->returnValue('1.15.0'));

        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->method('fcpoGetModuleVersion')->will($this->returnValue('1.14.0'));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertEquals('1.15.0', $oTestObject->fcpoGetNewerVersion());
    }

    public function test_fcpoGetNewerVersion_UpToDateOrUnknown()
    {
        $oHelper = $this->getMockBuilder('fcpohelper')->disableOriginalConstructor()->getMock();
        $oHelper->method('fcpoGetModuleVersion')->will($this->returnValue('1.14.0'));

        $oTestObject = $this->getMock('fcporeleasechecker', array('fcpoGetLatestVersion'));
        $oTestObject->method('fcpoGetLatestVersion')->will($this->onConsecutiveCalls('1.14.0', null));
        $this->invokeSetAttribute($oTestObject, '_oFcpoHelper', $oHelper);

        $this->assertNull($oTestObject->fcpoGetNewerVersion());
        $this->assertNull($oTestObject->fcpoGetNewerVersion());
    }
}
