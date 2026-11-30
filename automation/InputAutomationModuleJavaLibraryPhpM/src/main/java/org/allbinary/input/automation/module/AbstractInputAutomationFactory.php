<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class AbstractInputAutomationFactory extends \org\allbinary\input\automation\module\InputAutomationModuleFactoryInterface {
    public $name = null;
    public $jPanel = null;
    public $helpSet = null;
    public static $jci_AbstractInputAutomationFactory = false;

    public static function jclinit() {
        if (self::$jci_AbstractInputAutomationFactory) {
            return;
        }
        self::$jci_AbstractInputAutomationFactory = true;
    }

    public function initFields_AbstractInputAutomationFactory() {
        return $this;
    }
    public function jinit_AbstractInputAutomationFactory_3($name, $jPanel, $helpSet) {
        $this->jinit_InputAutomationModuleFactoryInterface_0();
        $this->initFields_AbstractInputAutomationFactory();
        $this->name = $name;
        $this->jPanel = $jPanel;
        $this->helpSet = $helpSet;
        return $this;
    }
    public function jinit_AbstractInputAutomationFactory_2($name, $jPanel) {
        $this->jinit_InputAutomationModuleFactoryInterface_0();
        $this->initFields_AbstractInputAutomationFactory();
        $this->name = $name;
        $this->jPanel = $jPanel;
        $url = \JR::getClass($this)->getResource_1('/help/Help.hs');
        $this->helpSet = \org\allbinary\logic\java\help\JavaHelpUtil::getInstance_0()->getHelpSet_1($url);
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getConfigurationJPanel_0() {
        return $this->jPanel;
    }
    public function getHelpSet_0() {
        return $this->helpSet;
    }
}

\org\allbinary\input\automation\module\AbstractInputAutomationFactory::jclinit();

