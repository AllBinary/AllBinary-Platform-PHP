<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class FedExShippingModule extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\modules\ShippingInterface {
    public $name = null;
    public $description = null;
    public static $jci_FedExShippingModule = false;

    public static function jclinit() {
        if (self::$jci_FedExShippingModule) {
            return;
        }
        self::$jci_FedExShippingModule = true;
    }

    public function initFields_FedExShippingModule() {
        $this->name = 'FedEx';
        $this->description = 'Fast Mail';
        return $this;
    }
    public function jinit_FedExShippingModule_0() {
        $this->jinit_Object_0();
        $this->initFields_FedExShippingModule();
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

\org\allbinary\business\user\commerce\shipping\modules\FedExShippingModule::jclinit();

