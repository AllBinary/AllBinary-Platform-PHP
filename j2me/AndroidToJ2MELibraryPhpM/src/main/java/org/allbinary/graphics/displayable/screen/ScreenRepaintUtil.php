<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class ScreenRepaintUtil extends \java\lang\Object_ {
    public static $jci_ScreenRepaintUtil = false;

    public static function jclinit() {
        if (self::$jci_ScreenRepaintUtil) {
            return;
        }
        self::$jci_ScreenRepaintUtil = true;
    }

    public function initFields_ScreenRepaintUtil() {
        return $this;
    }

    public function jinit_ScreenRepaintUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenRepaintUtil();
        return $this;
    }
    public static function repaint_1($displayable) {
        $canvas = $displayable;
        $canvas->repaint_0();
    }
}

\org\allbinary\graphics\displayable\screen\ScreenRepaintUtil::jclinit();

