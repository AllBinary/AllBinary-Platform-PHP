<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware;

class HardwareFactory extends \java\lang\Object_ {
    public $SINGLETON = null;
    public static $jci_HardwareFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HardwareFactory) {
            return;
        }
        self::$jci_HardwareFactory = true;
        self::$instance = (new \org\allbinary\logic\system\hardware\HardwareFactory())->jinit_HardwareFactory_0();
    }

    public function initFields_HardwareFactory() {
        $this->SINGLETON = \org\allbinary\logic\system\hardware\NoHardware::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HardwareFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HardwareFactory();
        return $this;
    }
    public function getInstance_1($os) {
        try {
            return $this->SINGLETON;
        } catch (\Throwable $jxN66932) {
            $jcN66932 = \JR::caught($jxN66932);
            if (($jcN66932 instanceof \java\lang\Exception)) {
                $e = $jcN66932;
            throw \JR::t($e);
            } else {
                throw $jxN66932;
            }
        }
    }
}

\org\allbinary\logic\system\hardware\HardwareFactory::jclinit();

