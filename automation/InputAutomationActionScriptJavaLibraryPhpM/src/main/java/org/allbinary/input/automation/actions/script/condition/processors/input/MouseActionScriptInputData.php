<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class MouseActionScriptInputData extends \java\lang\Object_ {
    public static $jci_MouseActionScriptInputData = false;
    public static $NAME = 'MOUSE_ACTION_INPUT_NAME';
    public static $BUTTONS = 'MOUSE_ACTION_INPUT_BUTTONS';
    public static $MOVE = 'MOUSE_ACTION_INPUT_MOVE';
    public static $MOVE_X = 'MOUSE_ACTION_INPUT_MOVE_X';
    public static $MOVE_Y = 'MOUSE_ACTION_INPUT_MOVE_Y';

    public static function jclinit() {
        if (self::$jci_MouseActionScriptInputData) {
            return;
        }
        self::$jci_MouseActionScriptInputData = true;
    }

    public function initFields_MouseActionScriptInputData() {
        return $this;
    }
    public function jinit_MouseActionScriptInputData_0() {
        $this->jinit_Object_0();
        $this->initFields_MouseActionScriptInputData();
        return $this;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputData::jclinit();

