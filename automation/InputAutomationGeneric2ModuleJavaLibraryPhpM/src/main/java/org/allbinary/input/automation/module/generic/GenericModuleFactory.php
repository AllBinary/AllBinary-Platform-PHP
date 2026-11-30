<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic;

class GenericModuleFactory extends \org\allbinary\input\automation\module\AbstractInputAutomationFactory {
    public static $jci_GenericModuleFactory = false;
    public static $NAME = null;

    public static function jclinit() {
        if (self::$jci_GenericModuleFactory) {
            return;
        }
        self::$jci_GenericModuleFactory = true;
        self::$NAME = ('Generic' . \JR::s(\org\allbinary\input\automation\module\InputAutomationModuleData::$MODULE_NAME_END));
    }

    public function initFields_GenericModuleFactory() {
        return $this;
    }
    public function jinit_GenericModuleFactory_0() {
        $this->jinit_AbstractInputAutomationFactory_2(self::$NAME, (new \org\allbinary\input\automation\module\generic\configuration\GenericModuleConfigurationJPanel())->jinit_GenericModuleConfigurationJPanel_0());
        $this->initFields_GenericModuleFactory();
        return $this;
    }
    public function getInstance_0() {
        $genericProfile = ($this->getConfigurationJPanel_0())->getSelectedGenericProfile_0();
        $inputAutomationActionInterface = (new \org\allbinary\input\automation\module\generic\GenericInputAutomationAction())->jinit_GenericInputAutomationAction_0();
        return (new \org\allbinary\input\automation\module\generic\GenericInputAutomationWorker())->jinit_GenericInputAutomationWorker_4($inputAutomationActionInterface, $genericProfile, (new \org\allbinary\input\automation\module\generic\constraints\NoMotionRectangleConstraints())->jinit_NoMotionRectangleConstraints_0(), (new \org\allbinary\input\automation\module\generic\constraints\NoImageComparatorConstraints())->jinit_NoImageComparatorConstraints_0());
    }
}

\org\allbinary\input\automation\module\generic\GenericModuleFactory::jclinit();

