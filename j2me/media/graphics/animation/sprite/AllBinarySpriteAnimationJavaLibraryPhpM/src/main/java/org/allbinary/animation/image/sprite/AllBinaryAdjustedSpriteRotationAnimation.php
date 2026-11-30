<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class AllBinaryAdjustedSpriteRotationAnimation extends \org\allbinary\animation\image\sprite\AllBinarySpriteRotationAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AllBinaryAdjustedSpriteRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryAdjustedSpriteRotationAnimation) {
            return;
        }
        self::$jci_AllBinaryAdjustedSpriteRotationAnimation = true;
    }

    public function initFields_AllBinaryAdjustedSpriteRotationAnimation() {
        return $this;
    }
    public function jinit_AllBinaryAdjustedSpriteRotationAnimation_5($sprite, $image, $dx, $dy, $animationBehavior) {
        $this->jinit_AllBinarySpriteRotationAnimation_3($sprite, $image, $animationBehavior);
        $this->initFields_AllBinaryAdjustedSpriteRotationAnimation();
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function paintXY_3($g, $x, $y) {
        $this->sprite->setPosition_2(\JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
        $this->paint_1($g);
    }
}

\org\allbinary\animation\image\sprite\AllBinaryAdjustedSpriteRotationAnimation::jclinit();

