<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class Globals extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_Globals = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_Globals) {
            return;
        }
        self::$jci_Globals = true;
        self::$instance = (new \org\allbinary\globals\Globals())->jinit_Globals_0();
    }

    public function initFields_Globals() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_Globals_0() {
        $this->jinit_Object_0();
        $this->initFields_Globals();
        return $this;
    }
    public function init_2($classLoader, $pathString) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $appUrlGlobals = (new \org\allbinary\globals\AppUrlGlobals())->jinit_AppUrlGlobals_0();
        $appUrlGlobals->setWebappPath_1($pathString);
        \org\allbinary\globals\URLGLOBALS::init_1($appUrlGlobals);
        \org\allbinary\logic\system\loader\WebappClassLoaderInfo::setLoader_1($classLoader);
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Setting Up AllBinary System Configuration Args: ');
        $stringBuffer->append_1($pathString);
        $stringBuffer->append_1(' ClassLoader: ');
        $stringBuffer->append_1(\JR::getClass($classLoader)->getName_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->INIT);
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($pathString)) {
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1('No Path Provided. Using Process Path: ');
            $stringBuffer->append_1($pathString);
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->EQUALS);
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->INIT);
        }
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1('Webapp Path Set To: ');
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->INIT);
    }
}

\org\allbinary\globals\Globals::jclinit();

