<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot\osgi;

class InputAutomationRobotBundleActivator extends \java\lang\Object_ implements \org\osgi\framework\BundleActivator {
    public $logUtil = null;
    public $commonStrings = null;
    public $inputRobotInterface = null;
    public $serviceFactory = null;
    public static $jci_InputAutomationRobotBundleActivator = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationRobotBundleActivator) {
            return;
        }
        self::$jci_InputAutomationRobotBundleActivator = true;
    }

    public function initFields_InputAutomationRobotBundleActivator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationRobotBundleActivator_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationRobotBundleActivator();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function registerAsService_1($bundleContext) {
        \org\allbinary\osgi\OSGIActivatorUtil::registerAsService_3($bundleContext, $this->getServiceFactory_0(), \JR::classOf('\bundle\input\automation\robot\InputAutomationRobotServiceInterface')->getName_0());
    }
    public function getInputAutomationRobotChangeListener_1($context) {
        $serviceReference = $context->getServiceReference_1(\JR::classOf('\bundle\input\automation\robot\InputAutomationRobotChangeListener')->getName_0());
        if (($serviceReference !== null)) {
            $inputAutomationRobotChangeListener = $context->getService_1($serviceReference);
            if (($inputAutomationRobotChangeListener === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Service For ServiceReference'));
            }
            return $inputAutomationRobotChangeListener;
        } else {
            $this->logUtil->putF_3(('No ServiceReference: ' . \JR::s(\JR::classOf('\bundle\input\automation\robot\InputAutomationRobotChangeListener')->getName_0())), $this, 'getInputAutomationRobotChangeListener');
            return null;
        }
    }
    public function addRobots_1($context) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'addRobots');
            $inputAutomationRobotChangeListener = $this->getInputAutomationRobotChangeListener_1($context);
            if (($inputAutomationRobotChangeListener !== null)) {
                $index = 0;
                for (; ($index < \count($this->getInputRobotInterface_0())); $index = \JR::i32($index + 1)) {
                    $inputAutomationRobotChangeEvent = \org\allbinary\input\automation\robot\osgi\InputAutomationRobotUtil::getChangeEvent_1($this->getInputRobotInterface_0()[$index]);
                    $inputAutomationRobotChangeListener->onAdd_1($inputAutomationRobotChangeEvent);
                }
            }
        } catch (\Throwable $jxN69289) {
            $jcN69289 = \JR::caught($jxN69289);
            if (($jcN69289 instanceof \java\lang\Exception)) {
                $e = $jcN69289;
            $this->logUtil->putF_3($this->commonStrings->EXCEPTION, $this, 'addModules');
            } else {
                throw $jxN69289;
            }
        }
    }
    public function removeRobots_1($context) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'removeRobots');
            $inputAutomationRobotChangeListener = $this->getInputAutomationRobotChangeListener_1($context);
            if (($inputAutomationRobotChangeListener !== null)) {
                $index = 0;
                for (; ($index < \count($this->getInputRobotInterface_0())); $index = \JR::i32($index + 1)) {
                    $inputAutomationRobotChangeEvent = \org\allbinary\input\automation\robot\osgi\InputAutomationRobotUtil::getChangeEvent_1($this->getInputRobotInterface_0()[$index]);
                    $inputAutomationRobotChangeListener->onRemove_1($inputAutomationRobotChangeEvent);
                }
            }
        } catch (\Throwable $jxN69742) {
            $jcN69742 = \JR::caught($jxN69742);
            if (($jcN69742 instanceof \java\lang\Exception)) {
                $e = $jcN69742;
            $this->logUtil->putF_3($this->commonStrings->EXCEPTION, $this, 'removeRobots');
            } else {
                throw $jxN69742;
            }
        }
    }
    public function start_1($context) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->START);
        $this->addRobots_1($context);
        $this->registerAsService_1($context);
    }
    public function stop_1($context) {
        $this->logUtil->putF_3('Stop', $this, $this->commonStrings->START);
        $this->removeRobots_1($context);
    }
    public function getServiceFactory_0() {
        return $this->serviceFactory;
    }
    public function setServiceFactory_1($serviceObject) {
        $this->serviceFactory = $serviceObject;
    }
    public function getInputRobotInterface_0() {
        return $this->inputRobotInterface;
    }
    public function setInputRobotInterface_1($inputRobotInterface) {
        $this->inputRobotInterface = $inputRobotInterface;
    }
}

\org\allbinary\input\automation\robot\osgi\InputAutomationRobotBundleActivator::jclinit();

