<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class AdjustedSpriteIndexedAnimation extends \org\allbinary\animation\image\sprite\SpriteIndexedAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedSpriteIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedSpriteIndexedAnimation) {
            return;
        }
        self::$jci_AdjustedSpriteIndexedAnimation = true;
    }

    public function initFields_AdjustedSpriteIndexedAnimation() {
        return $this;
    }
    public function jinit_AdjustedSpriteIndexedAnimation_6($sprite, $image, $basicColorArray, $dx, $dy, $animationBehavior) {
        $this->jinit_SpriteIndexedAnimation_4($sprite, $image, $basicColorArray, $animationBehavior);
        $this->initFields_AdjustedSpriteIndexedAnimation();
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function paintFrame_4($graphics, $frame, $x, $y) {
        $this->setFrame_1($frame);
        $this->sprite->setPosition_2(\JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
        parent::paint_1($graphics);
    }
    public function paintXY_3($g, $x, $y) {
        $this->sprite->setPosition_2(\JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
        parent::paint_1($g);
    }
    public function paint_1($g) {
        $this->sprite->setPosition_2($this->dx, $this->dy);
        parent::paint_1($g);
    }
}

\org\allbinary\animation\image\sprite\AdjustedSpriteIndexedAnimation::jclinit();

