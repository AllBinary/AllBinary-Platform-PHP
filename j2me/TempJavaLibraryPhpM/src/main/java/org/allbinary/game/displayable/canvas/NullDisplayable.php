<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class NullDisplayable extends \javax\microedition\lcdui\Canvas {
    public static $jci_NullDisplayable = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NullDisplayable) {
            return;
        }
        self::$jci_NullDisplayable = true;
        self::$SINGLETON = (new \org\allbinary\game\displayable\canvas\NullDisplayable())->jinit_NullDisplayable_0();
    }

    public function initFields_NullDisplayable() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_NullDisplayable_0() {
        $this->jinit_Canvas_0();
        $this->initFields_NullDisplayable();
        return $this;
    }
    public function paint_1($graphics) {
    }
}

\org\allbinary\game\displayable\canvas\NullDisplayable::jclinit();

