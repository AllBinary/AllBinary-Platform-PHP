<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class UspsShippingModule extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\modules\ShippingInterface {
    public $name = null;
    public $description = null;
    public static $jci_UspsShippingModule = false;

    public static function jclinit() {
        if (self::$jci_UspsShippingModule) {
            return;
        }
        self::$jci_UspsShippingModule = true;
    }

    public function initFields_UspsShippingModule() {
        $this->name = 'USPS';
        $this->description = 'Snail Mail';
        return $this;
    }
    public function jinit_UspsShippingModule_0() {
        $this->jinit_Object_0();
        $this->initFields_UspsShippingModule();
        return $this;
    }
    public function getCost_1($order) {
        return (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
    }
    public function getDescription_0() {
        return $this->description;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\business\user\commerce\shipping\modules\UspsShippingModule::jclinit();

