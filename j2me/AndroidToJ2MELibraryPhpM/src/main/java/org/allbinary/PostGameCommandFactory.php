<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class PostGameCommandFactory extends \java\lang\Object_ {
    public static $jci_PostGameCommandFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PostGameCommandFactory) {
            return;
        }
        self::$jci_PostGameCommandFactory = true;
        self::$instance = (new \org\allbinary\PostGameCommandFactory())->jinit_PostGameCommandFactory_0();
    }

    public function initFields_PostGameCommandFactory() {
        return $this;
    }

    public function jinit_PostGameCommandFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PostGameCommandFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function addCommands_1($canvas) {
        $operatingSystemInterface = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        if ((!$operatingSystemInterface->isOverScan_0())) {
            $canvas->addCommand_1($gameCommandsFactory->TOGGLE_KEYBOARD);
        }
        \org\allbinary\game\configuration\feature\MultiPlayerGameFeatureFactory::getInstance_0()->addCommands_1($canvas);
    }
}

\org\allbinary\PostGameCommandFactory::jclinit();

