<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class NoShippingModule extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\modules\ShippingInterface {
    public $commonStrings = null;
    public $name = null;
    public $description = null;
    public static $jci_NoShippingModule = false;

    public static function jclinit() {
        if (self::$jci_NoShippingModule) {
            return;
        }
        self::$jci_NoShippingModule = true;
    }

    public function initFields_NoShippingModule() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->name = 'No Shipping';
        $this->description = 'This shipping method is for items that are not shipped.';
        return $this;
    }
    public function jinit_NoShippingModule_0() {
        $this->jinit_Object_0();
        $this->initFields_NoShippingModule();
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

\org\allbinary\business\user\commerce\shipping\modules\NoShippingModule::jclinit();

