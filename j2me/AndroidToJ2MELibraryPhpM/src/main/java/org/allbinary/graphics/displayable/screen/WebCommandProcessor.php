<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class WebCommandProcessor extends \java\lang\Object_ {
    public $logUtil = null;
    public $aboutCommandProcessor = null;
    public $WEB_VIEW_ACTIVITY = null;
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
        $this->WEB_VIEW_ACTIVITY = 'org.allbinary.android.activity.WebViewActivity';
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
            $context = $this->aboutCommandProcessor->getContext_0();
            $intent = (new \android\content\Intent())->jinit_Intent_2($context, \org\allbinary\TsUtil::getInstance_0()->getClassClassLoader_1($this)->loadClass_1($this->WEB_VIEW_ACTIVITY));
            $intent->putExtra_2($this->aboutCommandProcessor->URL, $this->list->removeAt_1(0));
            $intent->setFlags_1(\android\content\Intent::$FLAG_ACTIVITY_NEW_TASK);
            $context->startActivity_1($intent);
        } catch (\Throwable $jxN76998) {
            $jcN76998 = \JR::caught($jxN76998);
            if (($jcN76998 instanceof \java\lang\ClassNotFoundException)) {
                $e = $jcN76998;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'process', $e);
            } else {
                throw $jxN76998;
            }
        }
    }
}

\org\allbinary\graphics\displayable\screen\WebCommandProcessor::jclinit();

