<?php
// Generated Code Do Not Modify
namespace org\allbinary\osgi\service;

class InputAutomationServiceConsumer extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $osgiServiceUtil = null;
    public $registryName = null;
    public $bundleContext = null;
    public $osgiServiceVisitorInterface = null;
    public static $jci_InputAutomationServiceConsumer = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationServiceConsumer) {
            return;
        }
        self::$jci_InputAutomationServiceConsumer = true;
    }

    public function initFields_InputAutomationServiceConsumer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->osgiServiceUtil = \org\allbinary\osgi\service\OSGIServiceUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationServiceConsumer_3($registryName, $bundleContext, $osgiServiceVisitorInterface) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationServiceConsumer();
        $this->setRegistryName_1($registryName);
        $this->setBundleContext_1($bundleContext);
        $this->setOsgiServiceVisitorInterface_1($osgiServiceVisitorInterface);
        return $this;
    }
    public function process_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->PROCESS);
        $vector = $this->osgiServiceUtil->getServicesObjectVector_2($this->getBundleContext_0(), $this->getServiceReferences_0());
        $this->logUtil->putF_3((('Processing ' . ($vector->size_0())) . ' Services'), $this, $this->commonStrings->PROCESS);
        $size = $vector->size_0();
        $osgiServiceInterface = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $osgiServiceInterface = $vector->get_1($index);
            if ((!$this->getOsgiServiceVisitorInterface_0()->visit_1($osgiServiceInterface))) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Unable to process service: ' . \JR::str($osgiServiceInterface))));
            }
        }
    }
    public function getServiceReferences_0() {
        return $this->getBundleContext_0()->getServiceReferences_2($this->getRegistryName_0(), null);
    }
    public function getBundleContext_0() {
        return $this->bundleContext;
    }
    public function setBundleContext_1($aBundleContext) {
        $this->bundleContext = $aBundleContext;
    }
    public function getRegistryName_0() {
        return $this->registryName;
    }
    public function setRegistryName_1($registryName) {
        $this->registryName = $registryName;
    }
    public function getOsgiServiceVisitorInterface_0() {
        return $this->osgiServiceVisitorInterface;
    }
    public function setOsgiServiceVisitorInterface_1($osgiServiceVisitorInterface) {
        $this->osgiServiceVisitorInterface = $osgiServiceVisitorInterface;
    }
}

\org\allbinary\osgi\service\InputAutomationServiceConsumer::jclinit();

