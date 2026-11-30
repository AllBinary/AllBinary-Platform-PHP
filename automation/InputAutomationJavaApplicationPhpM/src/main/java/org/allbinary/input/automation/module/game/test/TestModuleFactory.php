<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game\test;

class TestModuleFactory extends \org\allbinary\input\automation\module\AbstractInputAutomationFactory {
    public $blankModuleConfigurationJPanel = null;
    public static $jci_TestModuleFactory = false;
    public static $NAME = null;

    public static function jclinit() {
        if (self::$jci_TestModuleFactory) {
            return;
        }
        self::$jci_TestModuleFactory = true;
        self::$NAME = ('Test New Game' . \JR::s(\org\allbinary\input\automation\module\InputAutomationModuleData::$MODULE_NAME_END));
    }

    public function initFields_TestModuleFactory() {
        return $this;
    }
    public function jinit_TestModuleFactory_0() {
        $this->jinit_AbstractInputAutomationFactory_2(self::$NAME, (new \org\allbinary\input\automation\module\configuration\BlankModuleConfigurationJPanel())->jinit_BlankModuleConfigurationJPanel_0());
        $this->initFields_TestModuleFactory();
        return $this;
    }
    public function getName_0() {
        return self::$NAME;
    }
    public function getConfigurationJPanel_0() {
        return $this->blankModuleConfigurationJPanel;
    }
    public function getInstance_0() {
        return null;
    }
}

\org\allbinary\input\automation\module\game\test\TestModuleFactory::jclinit();

