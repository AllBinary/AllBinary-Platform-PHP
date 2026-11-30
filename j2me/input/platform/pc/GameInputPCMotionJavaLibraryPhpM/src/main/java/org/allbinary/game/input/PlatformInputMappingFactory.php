<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class PlatformInputMappingFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $inputToGameKeyMapping = null;
    public static $jci_PlatformInputMappingFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PlatformInputMappingFactory) {
            return;
        }
        self::$jci_PlatformInputMappingFactory = true;
        self::$instance = (new \org\allbinary\game\input\PlatformInputMappingFactory())->jinit_PlatformInputMappingFactory_0();
    }

    public function initFields_PlatformInputMappingFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->inputToGameKeyMapping = \org\allbinary\game\input\mapping\PersistentInputMapping::getNullInstance_0();
        return $this;
    }

    public function jinit_PlatformInputMappingFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformInputMappingFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getPersistentInputMappingInstance_0() {
        try {
            if ((\JR::same($this->inputToGameKeyMapping, \org\allbinary\game\input\mapping\PersistentInputMapping::getNullInstance_0()))) {
                $this->inputToGameKeyMapping = (new \org\allbinary\game\input\MotionLaptopGameInputMapping())->jinit_MotionLaptopGameInputMapping_0();
            }
        } catch (\Throwable $jxN68219) {
            $jcN68219 = \JR::caught($jxN68219);
            if (($jcN68219 instanceof \java\lang\Exception)) {
                $e = $jcN68219;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            } else {
                throw $jxN68219;
            }
        }
        return $this->inputToGameKeyMapping;
    }
}

\org\allbinary\game\input\PlatformInputMappingFactory::jclinit();

