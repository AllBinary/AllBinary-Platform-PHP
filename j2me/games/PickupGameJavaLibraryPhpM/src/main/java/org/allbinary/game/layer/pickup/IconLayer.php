<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class IconLayer extends \org\allbinary\layer\AllBinaryLayer {
    public $animationInterface = null;
    public static $jci_IconLayer = false;
    public static $NULL_ICON_LAYER = null;

    public static function jclinit() {
        if (self::$jci_IconLayer) {
            return;
        }
        self::$jci_IconLayer = true;
        self::$NULL_ICON_LAYER = (new \org\allbinary\game\layer\pickup\IconLayer())->jinit_IconLayer_3(\org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0), 0, 0);
    }

    public function initFields_IconLayer() {
        return $this;
    }
    public function jinit_IconLayer_3($animationInterface, $width, $height) {
        $this->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, $width, $height), \org\allbinary\view\ViewPosition::getInstanceD_0());
        $this->initFields_IconLayer();
        $this->animationInterface = $animationInterface;
        return $this;
    }
    public function paint_1($graphics) {
        $this->animationInterface->paintXY_3($graphics, $this->x, $this->y);
    }
    public function paintThreed_1($graphics) {
        $this->animationInterface->paintThreedXYZ_4($graphics, $this->x, $this->y, $this->z);
    }
    public function getAnimationInterface_0() {
        return $this->animationInterface;
    }
}

\org\allbinary\game\layer\pickup\IconLayer::jclinit();

