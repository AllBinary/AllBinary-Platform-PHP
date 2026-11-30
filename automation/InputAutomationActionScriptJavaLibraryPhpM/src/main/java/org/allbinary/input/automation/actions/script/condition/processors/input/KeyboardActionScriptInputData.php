<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class KeyboardActionScriptInputData extends \java\lang\Object_ {
    public static $jci_KeyboardActionScriptInputData = false;
    public static $NAME = 'KEY_ACTION_INPUT_NAME';
    public static $KEY = 'KEY_ACTION_INPUT_KEY';
    public static $DELAY_BETWEEN_KEYS = 'KEY_ACTION_INPUT_DELAY_BETWEEN_KEYS';
    public static $PRESS = 'KEY_ACTION_INPUT_PRESS';
    public static $RELEASE = 'KEY_ACTION_INPUT_RELEASE';

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputData) {
            return;
        }
        self::$jci_KeyboardActionScriptInputData = true;
    }

    public function initFields_KeyboardActionScriptInputData() {
        return $this;
    }
    public function jinit_KeyboardActionScriptInputData_0() {
        $this->jinit_Object_0();
        $this->initFields_KeyboardActionScriptInputData();
        return $this;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputData::jclinit();

