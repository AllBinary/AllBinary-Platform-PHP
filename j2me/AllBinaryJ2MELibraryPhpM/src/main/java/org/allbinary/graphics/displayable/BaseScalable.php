<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable;

class BaseScalable extends \java\lang\Object_ implements \org\allbinary\graphics\displayable\ScalableListener {
    public static $jci_BaseScalable = false;

    public static function jclinit() {
        if (self::$jci_BaseScalable) {
            return;
        }
        self::$jci_BaseScalable = true;
    }

    public function initFields_BaseScalable() {
        return $this;
    }

    public function jinit_BaseScalable_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseScalable();
        return $this;
    }
    public function getRatio_1($ratio) {
        return 1.0;
    }
    public function getLeft_1($xOffset) {
        return -1;
    }
    public function getTop_1($yOffset) {
        return -1;
    }
    public function scale_1($ratio) {
    }
}

\org\allbinary\graphics\displayable\BaseScalable::jclinit();

