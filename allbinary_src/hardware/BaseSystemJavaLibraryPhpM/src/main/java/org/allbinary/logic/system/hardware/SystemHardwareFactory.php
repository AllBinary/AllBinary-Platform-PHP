<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware;

class SystemHardwareFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $hardwareInterface = null;
    public static $jci_SystemHardwareFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SystemHardwareFactory) {
            return;
        }
        self::$jci_SystemHardwareFactory = true;
        self::$instance = (new \org\allbinary\logic\system\hardware\SystemHardwareFactory())->jinit_SystemHardwareFactory_0();
    }

    public function initFields_SystemHardwareFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->hardwareInterface = \org\allbinary\logic\system\hardware\NoHardware::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SystemHardwareFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SystemHardwareFactory();
        return $this;
    }
    public function getInstance_1($operatingSystemInterface) {
        try {
            if ((\JR::same($this->hardwareInterface, \org\allbinary\logic\system\hardware\NoHardware::getInstance_0()))) {
                $this->hardwareInterface = \org\allbinary\logic\system\hardware\HardwareFactory::getInstance_0()->getInstance_1($operatingSystemInterface);
            }
            $this->logUtil->putF_3('Found Hardware', $this, $this->commonStrings->CONSTRUCTOR);
        } catch (\Throwable $jxN68503) {
            $jcN68503 = \JR::caught($jxN68503);
            if (($jcN68503 instanceof \java\lang\Exception)) {
                $e = $jcN68503;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN68503;
            }
        }
        return $this->hardwareInterface;
    }
    public static function static_toString_0() {
        $systemHardwareFactory = \org\allbinary\logic\system\hardware\SystemHardwareFactory::getInstance_0();
        $osBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $osBuffer->append_1("Hardware Info: \n");
        if (($systemHardwareFactory->hardwareInterface !== null)) {
            $osBuffer->append_1(\JV::toString_0($systemHardwareFactory->hardwareInterface));
        } else {
            $osBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        }
        return $osBuffer->toString_0();
    }
}

\org\allbinary\logic\system\hardware\SystemHardwareFactory::jclinit();

