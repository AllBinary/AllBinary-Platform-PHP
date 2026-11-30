<?php
// Generated Code Do Not Modify
namespace org\allbinary\input;

class AllBinarySensor extends \java\lang\Object_ implements \org\allbinary\input\AllBinarySensorListener {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_AllBinarySensor = false;
    public static $NULL_ALLBINARY_SENSOR = null;
    public static $max = 100;

    public static function jclinit() {
        if (self::$jci_AllBinarySensor) {
            return;
        }
        self::$jci_AllBinarySensor = true;
        self::$NULL_ALLBINARY_SENSOR = (new \org\allbinary\input\AllBinarySensor())->jinit_AllBinarySensor_0();
    }

    public function initFields_AllBinarySensor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AllBinarySensor_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinarySensor();
        return $this;
    }
    public function init_0() {
    }
    public function update_0() {
    }
    public static function setMax_1($max) {
        self::$max = $max;
    }
    public static function getMax_0() {
        return self::$max;
    }
    public function getId_0() {
        return \org\allbinary\input\AllBinarySensor::getMax_0();
    }
    public function shutdown_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'shutdown');
    }
    public function onSensorChange_0() {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->commonStrings->NOT_IMPLEMENTED, $this);
    }
}

\org\allbinary\input\AllBinarySensor::jclinit();

