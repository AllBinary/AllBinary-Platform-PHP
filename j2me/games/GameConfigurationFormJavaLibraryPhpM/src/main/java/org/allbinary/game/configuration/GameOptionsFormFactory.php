<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameOptionsFormFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_GameOptionsFormFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameOptionsFormFactory) {
            return;
        }
        self::$jci_GameOptionsFormFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\GameOptionsFormFactory())->jinit_GameOptionsFormFactory_0();
    }

    public function initFields_GameOptionsFormFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GameOptionsFormFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameOptionsFormFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor) {
        try {
            return (new \org\allbinary\game\configuration\GameOptionsForm())->jinit_GameOptionsForm_4($commandListener, $title, $backgrounBasicColor, $foregroundBasicColor);
        } catch (\Throwable $jxN75234) {
            $jcN75234 = \JR::caught($jxN75234);
            if (($jcN75234 instanceof \java\lang\Exception)) {
                $e = $jcN75234;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->INIT, $e);
            return \org\allbinary\graphics\displayable\screen\CommandForm::getNullCommandForm_0();
            } else {
                throw $jxN75234;
            }
        }
    }
}

\org\allbinary\game\configuration\GameOptionsFormFactory::jclinit();

