<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\osgi;

class InputAutomationModuleBundleActivator extends \java\lang\Object_ implements \org\osgi\framework\BundleActivator {
    public $logUtil = null;
    public $commonStrings = null;
    public $inputAutomationModuleInterface = null;
    public $serviceFactory = null;
    public static $jci_InputAutomationModuleBundleActivator = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationModuleBundleActivator) {
            return;
        }
        self::$jci_InputAutomationModuleBundleActivator = true;
    }

    public function initFields_InputAutomationModuleBundleActivator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationModuleBundleActivator_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleBundleActivator();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInputAutomationConfigurationModuleChangeListener_1($context) {
        $serviceReference = $context->getServiceReference_1(\JR::classOf('\bundle\input\automation\module\configuration\InputAutomationConfigurationModuleChangeListener')->getName_0());
        if (($serviceReference !== null)) {
            $inputAutomationConfigurationModuleChangeListener = $context->getService_1($serviceReference);
            if (($inputAutomationConfigurationModuleChangeListener === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Service For ServiceReference'));
            }
            return $inputAutomationConfigurationModuleChangeListener;
        } else {
            $this->logUtil->putF_3(('No ServiceReference: ' . \JR::s(\JR::classOf('\bundle\input\automation\module\configuration\InputAutomationConfigurationModuleChangeListener')->getName_0())), $this, 'addModules');
            return null;
        }
    }
    public function addModules_1($context) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'addModules');
            $inputAutomationConfigurationModuleChangeListener = $this->getInputAutomationConfigurationModuleChangeListener_1($context);
            if (($inputAutomationConfigurationModuleChangeListener !== null)) {
                $index = 0;
                for (; ($index < \count($this->getInputAutomationModuleInterface_0())); $index = \JR::i32($index + 1)) {
                    $inputAutomationConfigurationModuleChangeEvent = \org\allbinary\input\automation\configuration\InputAutomationConfigurationUtil::getChangeEvent_1($this->getInputAutomationModuleInterface_0()[$index]);
                    $inputAutomationConfigurationModuleChangeListener->onAdd_1($inputAutomationConfigurationModuleChangeEvent);
                }
            }
        } catch (\Throwable $jxN68792) {
            $jcN68792 = \JR::caught($jxN68792);
            if (($jcN68792 instanceof \java\lang\Exception)) {
                $e = $jcN68792;
            $this->logUtil->putF_3($this->commonStrings->EXCEPTION, $this, 'addModules');
            } else {
                throw $jxN68792;
            }
        }
    }
    public function registerAsService_1($bundleContext) {
        \org\allbinary\osgi\OSGIActivatorUtil::registerAsService_3($bundleContext, $this->getServiceFactory_0(), \JR::classOf('\bundle\input\automation\module\InputAutomationModuleServiceInterface')->getName_0());
    }
    public function removeModules_1($context) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'removeModules');
            $inputAutomationConfigurationModuleChangeListener = $this->getInputAutomationConfigurationModuleChangeListener_1($context);
            if (($inputAutomationConfigurationModuleChangeListener !== null)) {
                $index = 0;
                for (; ($index < \count($this->getInputAutomationModuleInterface_0())); $index = \JR::i32($index + 1)) {
                    $inputAutomationConfigurationModuleChangeEvent = \org\allbinary\input\automation\configuration\InputAutomationConfigurationUtil::getChangeEvent_1($this->getInputAutomationModuleInterface_0()[$index]);
                    $inputAutomationConfigurationModuleChangeListener->onRemove_1($inputAutomationConfigurationModuleChangeEvent);
                }
            }
        } catch (\Throwable $jxN69361) {
            $jcN69361 = \JR::caught($jxN69361);
            if (($jcN69361 instanceof \java\lang\Exception)) {
                $e = $jcN69361;
            $this->logUtil->putF_3($this->commonStrings->EXCEPTION, $this, 'removeModules');
            } else {
                throw $jxN69361;
            }
        }
    }
    public function start_1($context) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->START);
        $this->addModules_1($context);
        $this->registerAsService_1($context);
    }
    public function stop_1($context) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'stop');
        $this->removeModules_1($context);
    }
    public function getInputAutomationModuleInterface_0() {
        return $this->inputAutomationModuleInterface;
    }
    public function setInputAutomationModuleInterface_1($inputAutomationModuleInterface) {
        $this->inputAutomationModuleInterface = $inputAutomationModuleInterface;
    }
    public function getServiceFactory_0() {
        return $this->serviceFactory;
    }
    public function setServiceFactory_1($serviceObject) {
        $this->serviceFactory = $serviceObject;
    }
}

\org\allbinary\input\automation\module\osgi\InputAutomationModuleBundleActivator::jclinit();

