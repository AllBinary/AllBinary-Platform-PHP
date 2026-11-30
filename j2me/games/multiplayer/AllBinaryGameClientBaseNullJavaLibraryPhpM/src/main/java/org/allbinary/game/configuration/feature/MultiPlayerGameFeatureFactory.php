<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class MultiPlayerGameFeatureFactory extends \java\lang\Object_ {
    public static $jci_MultiPlayerGameFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MultiPlayerGameFeatureFactory) {
            return;
        }
        self::$jci_MultiPlayerGameFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\MultiPlayerGameFeatureFactory())->jinit_MultiPlayerGameFeatureFactory_0();
    }

    public function initFields_MultiPlayerGameFeatureFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MultiPlayerGameFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MultiPlayerGameFeatureFactory();
        return $this;
    }
    public function addCommands_1($anyType) {
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        $canvas = $anyType;
        $canvas->addCommand_1($gameCommandsFactory->QUIT_COMMAND);
    }
}

\org\allbinary\game\configuration\feature\MultiPlayerGameFeatureFactory::jclinit();

