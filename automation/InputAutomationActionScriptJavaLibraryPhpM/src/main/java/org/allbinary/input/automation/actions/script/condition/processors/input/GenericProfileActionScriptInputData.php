<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class GenericProfileActionScriptInputData extends \java\lang\Object_ {
    public static $jci_GenericProfileActionScriptInputData = false;
    public static $NAME = 'GENERIC_CONFIGURATION_PROFILE_ACTION_INPUT_NAME';
    public static $TYPE = 'GENERIC_CONFIGURATION_PROFILE_ACTION_INPUT_TYPE';
    public static $DELAY = 'GENERIC_CONFIGURATION_PROFILE_ACTION_INPUT_DELAY';

    public static function jclinit() {
        if (self::$jci_GenericProfileActionScriptInputData) {
            return;
        }
        self::$jci_GenericProfileActionScriptInputData = true;
    }

    public function initFields_GenericProfileActionScriptInputData() {
        return $this;
    }
    public function jinit_GenericProfileActionScriptInputData_0() {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileActionScriptInputData();
        return $this;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::jclinit();

