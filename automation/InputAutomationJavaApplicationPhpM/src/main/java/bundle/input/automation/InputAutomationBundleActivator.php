<?php
// Generated Code Do Not Modify
namespace bundle\input\automation;

class InputAutomationBundleActivator extends \java\lang\Object_ implements \org\osgi\framework\BundleActivator, \bundle\input\automation\InputAutomationBundleActivatorListenerInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_InputAutomationBundleActivator = false;
    public static $moduleManagementThread = null;
    public static $bundleContext = null;

    public static function jclinit() {
        if (self::$jci_InputAutomationBundleActivator) {
            return;
        }
        self::$jci_InputAutomationBundleActivator = true;
    }

    public function initFields_InputAutomationBundleActivator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_InputAutomationBundleActivator_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationBundleActivator();
        return $this;
    }
    public static function getBundleContext_0() {
        return self::$bundleContext;
    }
    public function start_1($bundleContext) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->START);
            self::$bundleContext = $bundleContext;
            self::$moduleManagementThread = (new \java\lang\Thread())->jinit_Thread_1((new \org\allbinary\input\automation\module\osgi\InputAutomationNewBundleRunnable())->jinit_InputAutomationNewBundleRunnable_1($this));
            self::$moduleManagementThread->start_0();
            \org\allbinary\input\automation\InputAutomationJFrame::create_1($this);
        } catch (\Throwable $jxN70734) {
            $jcN70734 = \JR::caught($jxN70734);
            if (($jcN70734 instanceof \java\lang\Exception)) {
                $e = $jcN70734;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START, $e);
            throw \JR::t($e);
            } else {
                throw $jxN70734;
            }
        }
    }
    public function registerAsService_0() {
        \org\allbinary\osgi\OSGIActivatorUtil::registerAsService_3($this->getBundleContext_0(), \org\allbinary\input\automation\osgi\InputAutomationServiceFactory::getInstance_0(), \JR::classOf('\bundle\input\automation\module\configuration\InputAutomationConfigurationModuleChangeListener')->getName_0());
        \org\allbinary\osgi\OSGIActivatorUtil::registerAsService_3($this->getBundleContext_0(), \org\allbinary\input\automation\osgi\InputAutomationServiceFactory::getInstance_0(), \JR::classOf('\bundle\input\automation\robot\InputAutomationRobotChangeListener')->getName_0());
    }
    public function useServices_0() {
        (new \org\allbinary\input\automation\robot\osgi\InputAutomationRobotServiceConsumer())->jinit_InputAutomationRobotServiceConsumer_1($this->getBundleContext_0())->process_0();
        (new \org\allbinary\input\automation\module\osgi\InputAutomationModuleServiceConsumer())->jinit_InputAutomationModuleServiceConsumer_1($this->getBundleContext_0())->process_0();
    }
    public function stop_1($context) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'stop');
        if ((\org\allbinary\input\automation\InputAutomationJFrame::getInstance_0() !== null)) {
            \org\allbinary\input\automation\InputAutomationJFrame::destroy_0();
        } else {
            $this->logUtil->putF_3('Nothing to stop', $this, 'stop');
        }
    }
}

\bundle\input\automation\InputAutomationBundleActivator::jclinit();

