<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class FullScreenUtil extends \java\lang\Object_ {
    public static $jci_FullScreenUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FullScreenUtil) {
            return;
        }
        self::$jci_FullScreenUtil = true;
        self::$instance = (new \org\allbinary\canvas\FullScreenUtil())->jinit_FullScreenUtil_0();
    }

    public function initFields_FullScreenUtil() {
        return $this;
    }

    public function jinit_FullScreenUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FullScreenUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function initOnRun_2($fullScreenInterface, $commandListener) {
    }
    public function init_1($fullScreenInterface) {
    }
    public function isScreenChange_1($isFullScreen) {
        return false;
    }
    public function isScreenChangeCanvas_1($fullScreenInterface) {
        return $this->isScreenChange_1($fullScreenInterface->isFullScreenMode_0());
    }
}

\org\allbinary\canvas\FullScreenUtil::jclinit();

