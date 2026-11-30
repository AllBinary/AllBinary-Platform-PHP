<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class UpsShippingModule extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\modules\ShippingInterface {
    public $name = null;
    public $description = null;
    public static $jci_UpsShippingModule = false;

    public static function jclinit() {
        if (self::$jci_UpsShippingModule) {
            return;
        }
        self::$jci_UpsShippingModule = true;
    }

    public function initFields_UpsShippingModule() {
        $this->name = 'UPS';
        $this->description = 'Brown Mail';
        return $this;
    }
    public function jinit_UpsShippingModule_0() {
        $this->jinit_Object_0();
        $this->initFields_UpsShippingModule();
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

\org\allbinary\business\user\commerce\shipping\modules\UpsShippingModule::jclinit();

