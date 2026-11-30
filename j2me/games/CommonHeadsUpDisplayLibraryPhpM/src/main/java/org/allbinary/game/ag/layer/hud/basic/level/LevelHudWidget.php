<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\level;

class LevelHudWidget extends \org\allbinary\game\graphics\hud\BasicHud implements \org\allbinary\graphics\paint\PaintableInterface {
    public $level = 0;
    public $maxlevel = 0;
    public $levelString = null;
    public $levelNumberCharArray = null;
    public $levelNumberTotalDigits = 0;
    public $offset = 0;
    public $primitiveLongUtil = null;
    public static $jci_LevelHudWidget = false;

    public static function jclinit() {
        if (self::$jci_LevelHudWidget) {
            return;
        }
        self::$jci_LevelHudWidget = true;
    }

    public function initFields_LevelHudWidget() {
        $this->levelNumberCharArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_CHAR_ARRAY;
        return $this;
    }
    public static function createHud_3($maxlevel, $location, $direction) {
        return (new \org\allbinary\game\ag\layer\hud\basic\level\LevelHudWidget())->jinit_LevelHudWidget_3($maxlevel, $location, $direction);
    }
    public function jinit_LevelHudWidget_3($maxlevel, $location, $direction) {
        $this->jinit_BasicHud_4($location, $direction, 2, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->GREY);
        $this->initFields_LevelHudWidget();
        $this->primitiveLongUtil = \org\allbinary\logic\math\PrimitiveLongUtil::createPowerOfTen_1(1000);
        $LEVEL = 'Lv ';
        $this->levelString = \JS::toCharArray_0($LEVEL);
        $this->maxlevel = $maxlevel;
        $this->level = $maxlevel;
        $this->update_0();
        $this->updateMaxHeight = 14;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->updateMaxWidth = \JR::i32($font->getSize_0() * 4);
        $this->offset = \JR::i32($font->charsWidth_3($this->levelString, 0, \count($this->levelString)) + $font->getSize_0());
        parent::updateMeasurement_1($graphics);
    }
    public function update_0() {
        $this->levelNumberCharArray = $this->primitiveLongUtil->getCharArray_1($this->level);
        $this->levelNumberTotalDigits = $this->primitiveLongUtil->getCurrentTotalDigits_0();
    }
    public function setLevel_1($level) {
        $this->level = $level;
        $this->update_0();
    }
    public function nextLevel_0() {
        $this->level = \JR::i32($this->level + 1);
        $this->update_0();
    }
    public function previousLevel_0() {
        $this->level = \JR::i32($this->level - 1);
        if (($this->level < 0)) {
            $this->level = 0;
        }
        $this->update_0();
    }
    public function isComplete_0() {
        if (($this->level <= $this->maxlevel)) {
            return false;
        } else {
            return true;
        }
    }
    public function paint_1($graphics) {
        parent::paintDX_8($graphics, $this->levelString, 0, \count($this->levelString), $this->levelNumberCharArray, 0, $this->levelNumberTotalDigits, $this->offset);
    }
    public function paintThreed_1($graphics) {
    }
}

\org\allbinary\game\ag\layer\hud\basic\level\LevelHudWidget::jclinit();

