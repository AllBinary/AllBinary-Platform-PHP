<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class GameAdStateFactory extends \java\lang\Object_ implements \org\allbinary\business\advertisement\GameAdStateFactoryInterface {
    public $gameAdStateArray = null;
    public $gameAdState = null;
    public static $jci_GameAdStateFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameAdStateFactory) {
            return;
        }
        self::$jci_GameAdStateFactory = true;
        self::$instance = (new \org\allbinary\business\advertisement\GameAdStateFactory())->jinit_GameAdStateFactory_0();
    }

    public function initFields_GameAdStateFactory() {
        $this->gameAdStateArray = \JR::arr([(new \org\allbinary\game\GameAdState())->jinit_GameAdState_1((new \org\allbinary\business\advertisement\AppNameLicensingAdConfiguration())->jinit_AppNameLicensingAdConfiguration_0())]);
        $this->gameAdState = $this->gameAdStateArray[0];
        return $this;
    }

    public function jinit_GameAdStateFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameAdStateFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getCurrentInstance_0() {
        return $this->gameAdState;
    }
    public function getInstanceForApp_1($softwareInformation) {
        $this->gameAdState = $this->gameAdStateArray[0];
        return $this->gameAdStateArray[0];
    }
    public function isEnabled_0() {
        return false;
    }
}

\org\allbinary\business\advertisement\GameAdStateFactory::jclinit();

