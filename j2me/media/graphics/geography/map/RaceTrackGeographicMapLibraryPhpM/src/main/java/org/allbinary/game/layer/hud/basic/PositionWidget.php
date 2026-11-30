<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\hud\basic;

class PositionWidget extends \org\allbinary\game\graphics\hud\BasicHud {
    public $position = 0;
    public $positionString = null;
    public static $jci_PositionWidget = false;

    public static function jclinit() {
        if (self::$jci_PositionWidget) {
            return;
        }
        self::$jci_PositionWidget = true;
    }

    public function initFields_PositionWidget() {
        $this->positionString = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_PositionWidget_4($position, $location, $direction, $basicColor) {
        $this->jinit_BasicHud_4($location, $direction, 2, $basicColor);
        $this->initFields_PositionWidget();
        $this->updateMaxHeight = 10;
        $this->updateMaxWidth = 40;
        return $this;
    }
    public function get_0() {
        return $this->position;
    }
    public function set_1($position) {
        $this->position = $position;
        $this->positionString = \org\allbinary\game\layer\hud\basic\PositionWidget::toString_1($this->get_0());
    }
    public function paint_1($graphics) {
        parent::paintString_2($graphics, $this->positionString);
    }
    public static function toString_1($position) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\java\lang\Integer::toString_1($position));
        if (($position == 1)) {
            $stringBuffer->append_1('st');
        } else if (($position == 2)) {
            $stringBuffer->append_1('nd');
        } else if (($position == 3)) {
            $stringBuffer->append_1('rd');
        } else {
            $stringBuffer->append_1('th');
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\layer\hud\basic\PositionWidget::jclinit();

