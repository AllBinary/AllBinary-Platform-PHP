<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class CanvasUtil extends \java\lang\Object_ {
    public static $jci_CanvasUtil = false;

    public static function jclinit() {
        if (self::$jci_CanvasUtil) {
            return;
        }
        self::$jci_CanvasUtil = true;
    }

    public function initFields_CanvasUtil() {
        return $this;
    }
    public function jinit_CanvasUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CanvasUtil();
        return $this;
    }
    public static function getKeyName_1($key) {
        $commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        if (($key == \javax\microedition\lcdui\Canvas::$UP)) {
            return $commonPhoneStrings->UP;
        } else if (($key == \javax\microedition\lcdui\Canvas::$DOWN)) {
            return $commonPhoneStrings->DOWN;
        } else if (($key == \javax\microedition\lcdui\Canvas::$RIGHT)) {
            return $commonPhoneStrings->RIGHT;
        } else if (($key == \javax\microedition\lcdui\Canvas::$LEFT)) {
            return $commonPhoneStrings->LEFT;
        } else if (($key == \javax\microedition\lcdui\Canvas::$FIRE)) {
            return $commonPhoneStrings->FIRE;
        }
        return 'UNKNOWN KEY';
    }
}

\org\allbinary\game\displayable\canvas\CanvasUtil::jclinit();

