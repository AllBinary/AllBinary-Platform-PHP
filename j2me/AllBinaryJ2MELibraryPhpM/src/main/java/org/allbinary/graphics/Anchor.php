<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class Anchor extends \java\lang\Object_ {
    public static $jci_Anchor = false;
    public static $TOP_LEFT = 0;

    public static function jclinit() {
        if (self::$jci_Anchor) {
            return;
        }
        self::$jci_Anchor = true;
        self::$TOP_LEFT = (\javax\microedition\lcdui\Graphics::$TOP & \javax\microedition\lcdui\Graphics::$LEFT);
    }

    public function initFields_Anchor() {
        return $this;
    }

    public function jinit_Anchor_0() {
        $this->jinit_Object_0();
        $this->initFields_Anchor();
        return $this;
    }
}

\org\allbinary\graphics\Anchor::jclinit();

