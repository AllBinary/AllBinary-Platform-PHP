<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class LockablePaintable extends \org\allbinary\graphics\form\ItemPaintable {
    public $animation = null;
    public $lockedIndex = 0;
    public static $jci_LockablePaintable = false;

    public static function jclinit() {
        if (self::$jci_LockablePaintable) {
            return;
        }
        self::$jci_LockablePaintable = true;
    }

    public function initFields_LockablePaintable() {
        $this->animation = \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1(\org\allbinary\logic\system\security\licensing\LockedResources::getInstance_0()->LOCKED_DEMO_GAME_FEATURE_RESOURCE)->getInstance_1(0);
        return $this;
    }
    public function jinit_LockablePaintable_1($lockedIndex) {
        $this->jinit_ItemPaintable_0();
        $this->initFields_LockablePaintable();
        $this->lockedIndex = $lockedIndex;
        return $this;
    }
    public function paint_4($graphics, $currentIndex, $x, $y) {
        if ((\org\allbinary\logic\system\security\licensing\LockedUtil::getInstance_0()->isLocked_0() && ($currentIndex >= $this->getLockedIndex_0()))) {
            $this->getAnimation_0()->paintXY_3($graphics, $x, $y);
        }
    }
    public function getLockedIndex_0() {
        return $this->lockedIndex;
    }
    public function getAnimation_0() {
        return $this->animation;
    }
}

\org\allbinary\graphics\form\LockablePaintable::jclinit();

