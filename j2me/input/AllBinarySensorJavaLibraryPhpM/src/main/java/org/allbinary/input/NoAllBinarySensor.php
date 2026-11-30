<?php
// Generated Code Do Not Modify
namespace org\allbinary\input;

class NoAllBinarySensor extends \org\allbinary\input\AllBinarySensor {
    public static $jci_NoAllBinarySensor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoAllBinarySensor) {
            return;
        }
        self::$jci_NoAllBinarySensor = true;
        self::$instance = (new \org\allbinary\input\NoAllBinarySensor())->jinit_NoAllBinarySensor_0();
    }

    public function initFields_NoAllBinarySensor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NoAllBinarySensor_0() {
        $this->jinit_AllBinarySensor_0();
        $this->initFields_NoAllBinarySensor();
        return $this;
    }
}

\org\allbinary\input\NoAllBinarySensor::jclinit();

