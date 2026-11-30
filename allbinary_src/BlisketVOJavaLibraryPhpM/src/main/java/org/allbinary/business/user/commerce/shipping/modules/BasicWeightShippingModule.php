<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class BasicWeightShippingModule extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\shipping\modules\ShippingInterface {
    public $commonStrings = null;
    public $name = null;
    public $description = null;
    public static $jci_BasicWeightShippingModule = false;

    public static function jclinit() {
        if (self::$jci_BasicWeightShippingModule) {
            return;
        }
        self::$jci_BasicWeightShippingModule = true;
    }

    public function initFields_BasicWeightShippingModule() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->name = 'Basic Shipping (5 to 7 working days)';
        $this->description = 'We will soon provide a variety of shipping methods.';
        return $this;
    }
    public function jinit_BasicWeightShippingModule_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicWeightShippingModule();
        return $this;
    }
    public function getCost_1($order) {
        $basket = $order->getBasket_0();
        $money = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
        $money->add_1($basket->getTotalWeight_0());
        $money->multiply_1(1);
        $money->add_1('3.50');
        return $money;
    }
    public function getDescription_0() {
        return $this->description;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\business\user\commerce\shipping\modules\BasicWeightShippingModule::jclinit();

