<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class PickUpShippingModule extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\modules\ShippingInterface {
    public $commonStrings = null;
    public $name = null;
    public $description = null;
    public static $jci_PickUpShippingModule = false;

    public static function jclinit() {
        if (self::$jci_PickUpShippingModule) {
            return;
        }
        self::$jci_PickUpShippingModule = true;
    }

    public function initFields_PickUpShippingModule() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->name = 'No Shipping (For Pickup Orders Only)';
        $this->description = 'This shipping method is for pickup orders only.';
        return $this;
    }
    public function jinit_PickUpShippingModule_0() {
        $this->jinit_Object_0();
        $this->initFields_PickUpShippingModule();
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

\org\allbinary\business\user\commerce\shipping\modules\PickUpShippingModule::jclinit();

