<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class InGameOptionsFormFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $SINGLETON = null;
    public static $jci_InGameOptionsFormFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InGameOptionsFormFactory) {
            return;
        }
        self::$jci_InGameOptionsFormFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_InGameOptionsFormFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->SINGLETON = \org\allbinary\graphics\displayable\screen\CommandForm::getNullCommandForm_0();
        return $this;
    }

    public function jinit_InGameOptionsFormFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InGameOptionsFormFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\configuration\InGameOptionsFormFactory())->jinit_InGameOptionsFormFactory_0();
        }
        return self::$instance;
    }
    public function init_5($commandListener, $initInterface, $title, $backgrounBasicColor, $foregroundBasicColor) {
        try {
            if ((\JR::same($this->SINGLETON, \org\allbinary\graphics\displayable\screen\CommandForm::getNullCommandForm_0()))) {
                $initInterface->init_0();
                $this->SINGLETON = (new \org\allbinary\game\configuration\InGameOptionsForm())->jinit_InGameOptionsForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
            }
        } catch (\Throwable $jxN75712) {
            $jcN75712 = \JR::caught($jxN75712);
            if (($jcN75712 instanceof \java\lang\Exception)) {
                $e = $jcN75712;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->INIT, $e);
            } else {
                throw $jxN75712;
            }
        }
    }
    public function get_0() {
        return $this->SINGLETON;
    }
}

\org\allbinary\game\configuration\InGameOptionsFormFactory::jclinit();

