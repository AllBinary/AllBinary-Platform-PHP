<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\address\shipping;

class ShippingAddressesEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ShippingAddressesEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShippingAddressesEntityFactory) {
            return;
        }
        self::$jci_ShippingAddressesEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory())->jinit_ShippingAddressesEntityFactory_0();
    }

    public function initFields_ShippingAddressesEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ShippingAddressesEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShippingAddressesEntityFactory();
        return $this;
    }
    public function getInstance_1($userName) {
        try {
            return (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($userName);
        } catch (\Throwable $jxN71460) {
            $jcN71460 = \JR::caught($jxN71460);
            if (($jcN71460 instanceof \java\lang\Exception)) {
                $e = $jcN71460;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getShippingAddressesEntityInstance()', $e);
            }
            return null;
            } else {
                throw $jxN71460;
            }
        }
    }
}

\org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::jclinit();

