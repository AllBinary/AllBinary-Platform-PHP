<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class AnimationCompositePaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable {
    public $animationInterface = null;
    public static $jci_AnimationCompositePaintable = false;

    public static function jclinit() {
        if (self::$jci_AnimationCompositePaintable) {
            return;
        }
        self::$jci_AnimationCompositePaintable = true;
    }

    public function initFields_AnimationCompositePaintable() {
        return $this;
    }
    public function jinit_AnimationCompositePaintable_1($animationInterface) {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_AnimationCompositePaintable();
        $this->animationInterface = $animationInterface;
        return $this;
    }
    public function paint_1($graphics) {
        $this->animationInterface->paintXY_3($graphics, 0, 0);
    }
    public function paintThreed_1($graphics) {
        $this->animationInterface->paintThreedXYZ_4($graphics, 0, 0, 0);
    }
}

\org\allbinary\graphics\paint\AnimationCompositePaintable::jclinit();

