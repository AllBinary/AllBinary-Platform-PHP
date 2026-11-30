<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class WebCommandProcessor extends \java\lang\Object_ {
    public $logUtil = null;
    public $aboutCommandProcessor = null;
    public $list = null;
    public static $jci_WebCommandProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WebCommandProcessor) {
            return;
        }
        self::$jci_WebCommandProcessor = true;
        self::$instance = (new \org\allbinary\graphics\displayable\screen\WebCommandProcessor())->jinit_WebCommandProcessor_0();
    }

    public function initFields_WebCommandProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->aboutCommandProcessor = \org\allbinary\graphics\displayable\screen\AboutCommandProcessor::getInstance_0();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_WebCommandProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_WebCommandProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_3($midletCommandListener, $command, $canvas) {
        try {
            if ((\java\awt\Desktop::isDesktopSupported_0() && \java\awt\Desktop::getDesktop_0()->isSupported_1(\java\awt\Desktop::$Action->BROWSE))) {
                \java\awt\Desktop::getDesktop_0()->browse_1((new \java\net\URI())->jinit_URI_1($this->list->removeAt_1(0)));
            }
        } catch (\Throwable $jxN76367) {
            $jcN76367 = \JR::caught($jxN76367);
            if (($jcN76367 instanceof \java\lang\Exception)) {
                $e = $jcN76367;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->PROCESS, $e);
            } else {
                throw $jxN76367;
            }
        }
    }
}

\org\allbinary\graphics\displayable\screen\WebCommandProcessor::jclinit();

