<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic;

class GenericConfigData extends \java\lang\Object_ {
    public static $jci_GenericConfigData = false;
    public static $RELATIVE_PATH = './';
    public static $CONFIG_PATH = 'modules/configs/';
    public static $MODULE_RELATIVE_PATH = null;
    public static $GAME_MODULE_RELATIVE_PATH = null;
    public static $MMO_GAME_MODULE_RELATIVE_PATH = null;
    public static $FREE_MMO_GAME_MODULE_RELATIVE_PATH = 'free/';

    public static function jclinit() {
        if (self::$jci_GenericConfigData) {
            return;
        }
        self::$jci_GenericConfigData = true;
        self::$MODULE_RELATIVE_PATH = ((\JR::s(self::$RELATIVE_PATH) . \JR::s(self::$CONFIG_PATH)) . 'allbinary/input/automation/module/');
        self::$GAME_MODULE_RELATIVE_PATH = (\JR::s(self::$MODULE_RELATIVE_PATH) . 'game/');
        self::$MMO_GAME_MODULE_RELATIVE_PATH = (\JR::s(self::$GAME_MODULE_RELATIVE_PATH) . 'mmog/');
    }

    public function initFields_GenericConfigData() {
        return $this;
    }
    public function jinit_GenericConfigData_0() {
        $this->jinit_Object_0();
        $this->initFields_GenericConfigData();
        return $this;
    }
}

\org\allbinary\input\automation\module\generic\GenericConfigData::jclinit();

