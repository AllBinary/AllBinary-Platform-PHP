<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class LicenseLoadingTypeFactory extends \java\lang\Object_ {
    public $INITIAL_LOADING = null;
    public $GAME_START = null;
    public $LOGIN = null;
    public $OTHER = null;
    public static $jci_LicenseLoadingTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LicenseLoadingTypeFactory) {
            return;
        }
        self::$jci_LicenseLoadingTypeFactory = true;
        self::$instance = (new \org\allbinary\game\midlet\LicenseLoadingTypeFactory())->jinit_LicenseLoadingTypeFactory_0();
    }

    public function initFields_LicenseLoadingTypeFactory() {
        $this->INITIAL_LOADING = (new \org\allbinary\game\midlet\LicenseLoadingType())->jinit_LicenseLoadingType_1('Initial Loading');
        $this->GAME_START = (new \org\allbinary\game\midlet\LicenseLoadingType())->jinit_LicenseLoadingType_1('Game Start');
        $this->LOGIN = (new \org\allbinary\game\midlet\LicenseLoadingType())->jinit_LicenseLoadingType_1('Login');
        $this->OTHER = (new \org\allbinary\game\midlet\LicenseLoadingType())->jinit_LicenseLoadingType_1('Other/Usually The First Non Demo Level');
        return $this;
    }

    public function jinit_LicenseLoadingTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseLoadingTypeFactory();
        return $this;
    }
    public static function getIntance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\midlet\LicenseLoadingTypeFactory::jclinit();

