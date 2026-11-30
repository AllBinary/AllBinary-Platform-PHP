<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\weapon\mine;

class MineWeaponResources extends \org\allbinary\game\layer\resources\BasicGameResources {
    public $DROP_TEXT_RESOURCE = null;
    public $DROP_RESOURCE = null;
    public $DROP_ICON_RESOURCE = null;
    public static $jci_MineWeaponResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MineWeaponResources) {
            return;
        }
        self::$jci_MineWeaponResources = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_MineWeaponResources() {
        $this->DROP_TEXT_RESOURCE = '/mine_drop_text_20_by_20.png';
        $this->DROP_RESOURCE = '/mine_drop_20_by_20.png';
        $this->DROP_ICON_RESOURCE = '/mine_drop_icon_20_by_20.png';
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\ag\layer\weapon\mine\MineWeaponResources())->jinit_MineWeaponResources_0();
        }
        return self::$instance;
    }
    public function jinit_MineWeaponResources_0() {
        $this->jinit_BasicGameResources_0();
        $this->initFields_MineWeaponResources();
        $ROOT = '/mine';
        $SMALL = '_20_by_20.png';
        $MEDIUM = $SMALL;
        $SIZE_FOUR = $SMALL;
        $SIZE_FIVE = $SMALL;
        $SIZE_SIX = $SMALL;
        $SIZE = \JR::arr([$SMALL, $MEDIUM, $SIZE_FOUR, $SIZE_FIVE, $SIZE_SIX]);
        parent::init_2($ROOT, $SIZE);
        return $this;
    }
}

\org\allbinary\game\ag\layer\weapon\mine\MineWeaponResources::jclinit();

