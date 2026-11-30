<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class GameLayerUtil extends \java\lang\Object_ {
    public static $jci_GameLayerUtil = false;

    public static function jclinit() {
        if (self::$jci_GameLayerUtil) {
            return;
        }
        self::$jci_GameLayerUtil = true;
    }

    public function initFields_GameLayerUtil() {
        return $this;
    }
    public function jinit_GameLayerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameLayerUtil();
        return $this;
    }
    public static function isOnScreen_1($layer) {
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $viewPosition = $layer->getViewPosition_0();
        return \org\allbinary\game\layer\GameLayerUtil::isInside_8($viewPosition->getX_0(), $viewPosition->getY_0(), $viewPosition->getX2_0(), $viewPosition->getY2_0(), 0, 0, $displayInfo->getLastWidth_0(), $displayInfo->getLastHeight_0());
    }
    public static function isInside_8($rectX1, $rectY1, $rectX2, $rectY2, $rect2X1, $rect2Y1, $rect2X2, $rect2Y2) {
        if ((((($rectX1 > $rect2X1) && ($rectX2 < $rect2X2)) && ($rectY1 > $rect2Y1)) && ($rectY2 < $rect2Y2))) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\game\layer\GameLayerUtil::jclinit();

