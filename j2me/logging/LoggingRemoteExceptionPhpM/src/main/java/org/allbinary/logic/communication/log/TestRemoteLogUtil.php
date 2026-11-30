<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class TestRemoteLogUtil extends \java\lang\Object_ {
    public static $jci_TestRemoteLogUtil = false;
    public static $PATH = "G:\\mnt\\bc\\mydev\\work\\allbinary_src\\licensing\\data\\";

    public static function jclinit() {
        if (self::$jci_TestRemoteLogUtil) {
            return;
        }
        self::$jci_TestRemoteLogUtil = true;
    }

    public function initFields_TestRemoteLogUtil() {
        return $this;
    }
    public function jinit_TestRemoteLogUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TestRemoteLogUtil();
        \org\allbinary\globals\Globals::getInstance_0()->init_2(\JR::getClass($this)->getClassLoader_0(), self::$PATH);
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->put_4($commonStrings->EXCEPTION, 'Test', 'TestClass', (new \java\lang\Exception())->jinit_Exception_1('Pretend Exception'));
        return $this;
    }
    public static function main_1($args) {
        (new \org\allbinary\logic\communication\log\TestRemoteLogUtil())->jinit_TestRemoteLogUtil_0();
    }
}

\org\allbinary\logic\communication\log\TestRemoteLogUtil::jclinit();

