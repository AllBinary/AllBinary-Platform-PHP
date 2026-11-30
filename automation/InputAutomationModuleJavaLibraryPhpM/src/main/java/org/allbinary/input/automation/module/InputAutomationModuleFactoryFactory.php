<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class InputAutomationModuleFactoryFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $hashMap = null;
    public $defaultListModelHelper = null;
    public $helpSetListenerInterface = null;
    public static $jci_InputAutomationModuleFactoryFactory = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationModuleFactoryFactory) {
            return;
        }
        self::$jci_InputAutomationModuleFactoryFactory = true;
    }

    public function initFields_InputAutomationModuleFactoryFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationModuleFactoryFactory_2($inputAutomationModuleConfigurations, $helpSetListenerInterface) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleFactoryFactory();
        $this->helpSetListenerInterface = $helpSetListenerInterface;
        $this->defaultListModelHelper = (new \org\allbinary\input\automation\module\DefaultListModelHelper())->jinit_DefaultListModelHelper_0();
        $this->hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $collection = $inputAutomationModuleConfigurations->getHashMap_0()->values_0();
        $iterator = $collection->iterator_0();
        $inputAutomationModuleConfiguration = null;
        while ($iterator->hasNext_0()) {
            $inputAutomationModuleConfiguration = $iterator->next_0();
            $this->add_1($inputAutomationModuleConfiguration);
        }
        $this->defaultListModelHelper->initDefaultModelList_0();
        $this->logUtil->putF_3((((('Loaded ' . ($this->hashMap->size_0())) . '/') . \JR::str($this->defaultListModelHelper->getListModel_0()->getSize_0())) . ' Input Automation Modules'), $this, 'Contructor');
        return $this;
    }
    public function add_1($inputAutomationModuleConfiguration) {
        $inputAutomationModuleInterface = $inputAutomationModuleConfiguration->getInputAutomationModuleInterface_0();
        $this->hashMap->put_2($inputAutomationModuleConfiguration->getName_0(), $inputAutomationModuleInterface);
        $this->defaultListModelHelper->add_1($inputAutomationModuleConfiguration->getName_0());
        $helpSet = $inputAutomationModuleInterface->getHelpSet_0();
        if ((!\org\allbinary\logic\java\help\JavaHelpSetNotifier::isNotified_1($helpSet))) {
            $helpSetEvent = (new \javax\help\event\HelpSetEvent())->jinit_HelpSetEvent_3($this, $helpSet, \javax\help\event\HelpSetEvent::$HELPSET_ADDED);
            $this->helpSetListenerInterface->helpSetAdded_1($helpSetEvent);
        }
    }
    public function getListModel_0() {
        return $this->defaultListModelHelper->getListModel_0();
    }
    public function getInstance_1($moduleName) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3(('Getting Module: ' . \JR::s($moduleName)), $this, $commonStrings->GET_INSTANCE);
        $inputAutomationModuleFactoryInterface = $this->hashMap->get_1($moduleName);
        if (($inputAutomationModuleFactoryInterface === null)) {
            $this->logUtil->putF_3((('Module: ' . \JR::s($moduleName)) . ' was null'), $this, $commonStrings->GET_INSTANCE);
        }
        return $inputAutomationModuleFactoryInterface;
    }
}

\org\allbinary\input\automation\module\InputAutomationModuleFactoryFactory::jclinit();

