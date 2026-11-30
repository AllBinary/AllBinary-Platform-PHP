<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class AllBinaryMediaManagerShutdown extends \java\lang\Object_ {
    public static $jci_AllBinaryMediaManagerShutdown = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryMediaManagerShutdown) {
            return;
        }
        self::$jci_AllBinaryMediaManagerShutdown = true;
        self::$instance = (new \org\allbinary\media\audio\AllBinaryMediaManagerShutdown())->jinit_AllBinaryMediaManagerShutdown_0();
    }

    public function initFields_AllBinaryMediaManagerShutdown() {
        return $this;
    }

    public function jinit_AllBinaryMediaManagerShutdown_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryMediaManagerShutdown();
        return $this;
    }
    public static function shutdown_1($soundsFactoryInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->putF_3($commonStrings->START, self::$instance, 'shutdown');
        \org\allbinary\media\audio\AllBinaryMediaManager::shutdown_1($soundsFactoryInterface);
    }
}

\org\allbinary\media\audio\AllBinaryMediaManagerShutdown::jclinit();

