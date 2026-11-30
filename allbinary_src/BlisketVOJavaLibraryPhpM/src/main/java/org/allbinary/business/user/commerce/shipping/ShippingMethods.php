<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping;

class ShippingMethods extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\ShippingMethodsInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $shippingVector = null;
    public $defaultShippingMethodInterface = null;
    public static $jci_ShippingMethods = false;

    public static function jclinit() {
        if (self::$jci_ShippingMethods) {
            return;
        }
        self::$jci_ShippingMethods = true;
    }

    public function initFields_ShippingMethods() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ShippingMethods_2($abeClientInformation, $storeFrontInterface) {
        $this->jinit_Object_0();
        $this->initFields_ShippingMethods();
        $this->defaultShippingMethodInterface = (new \org\allbinary\business\user\commerce\shipping\ShippingMethodsFactory())->jinit_ShippingMethodsFactory_2($abeClientInformation, $storeFrontInterface)->getDefaultInstance_0();
        $this->shippingVector = (new \org\allbinary\business\user\commerce\shipping\ShippingMethodsFactory())->jinit_ShippingMethodsFactory_2($abeClientInformation, $storeFrontInterface)->getInstance_0();
        return $this;
    }
    public function get_0() {
        return $this->shippingVector;
    }
    public function getShippingInterface_1($name) {
        $shipping = null;
        $size = $this->shippingVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $shipping = $this->shippingVector->get_1($index);
            if ((\JS::compareTo_1($name, $shipping->getName_0()) == 0)) {
                return $shipping;
            }
        }
        $error = ('Error Finding Shipping: ' . \JR::s($name));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SHIPPINGERROR)) {
            $this->logUtil->putF_3($this->commonStrings->EXCEPTION, $this, 'getShippingInterface(String name)');
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($error));
    }
    public function getDefault_0() {
        return $this->defaultShippingMethodInterface;
    }
}

\org\allbinary\business\user\commerce\shipping\ShippingMethods::jclinit();

