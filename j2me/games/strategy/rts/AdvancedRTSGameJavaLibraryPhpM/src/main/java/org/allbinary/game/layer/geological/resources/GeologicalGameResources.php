<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalGameResources extends \org\allbinary\game\layer\resources\BasicGameResources {
    public static $jci_GeologicalGameResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeologicalGameResources) {
            return;
        }
        self::$jci_GeologicalGameResources = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GeologicalGameResources() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\layer\geological\resources\GeologicalGameResources())->jinit_GeologicalGameResources_0();
        }
        return self::$instance;
    }
    public function jinit_GeologicalGameResources_0() {
        $this->jinit_BasicGameResources_0();
        $this->initFields_GeologicalGameResources();
        $ROOT = '/resource';
        $SMALL = '_20_by_20.png';
        $MEDIUM = $SMALL;
        $SIZE_FOUR = $SMALL;
        $SIZE_FIVE = $SMALL;
        $SIZE_SIX = $SMALL;
        $SIZE = \JR::arr([$SMALL, $MEDIUM, $SIZE_FOUR, $SIZE_FIVE, $SIZE_SIX]);
        parent::init_2($ROOT, $SIZE);
        return $this;
    }
    public function append_2($ROOT, $sizeString) {
        parent::append_2($ROOT, $sizeString);
    }
    public function getString_0() {
        if (\org\allbinary\AndroidUtil::isAndroid_0()) {
            return \org\allbinary\game\layer\resources\GameGraphicsResourceUtil::getInstance_0()->getStringForFeature_1(\org\allbinary\game\configuration\feature\GraphicsFeatureFactory::getInstance_0()->SPRITE_QUARTER_ROTATION_GRAPHICS);
        } else {
            return parent::getString_0();
        }
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalGameResources::jclinit();

