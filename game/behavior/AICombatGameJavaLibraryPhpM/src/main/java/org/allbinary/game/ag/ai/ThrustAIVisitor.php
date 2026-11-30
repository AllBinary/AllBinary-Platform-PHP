<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class ThrustAIVisitor extends \org\allbinary\logic\util\visitor\Visitor {
    public $logUtil = null;
    public $TRUE = null;
    public static $jci_ThrustAIVisitor = false;

    public static function jclinit() {
        if (self::$jci_ThrustAIVisitor) {
            return;
        }
        self::$jci_ThrustAIVisitor = true;
    }

    public function initFields_ThrustAIVisitor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->TRUE = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE;
        return $this;
    }
    public function jinit_ThrustAIVisitor_0() {
        $this->jinit_Visitor_0();
        $this->initFields_ThrustAIVisitor();
        return $this;
    }
    public function visit_1($anyType) {
        try {
            $basicAI = $anyType;
            $basicAI->processKeyAI_1(\javax\microedition\lcdui\Canvas::$UP);
        } catch (\Throwable $jxN75422) {
            $jcN75422 = \JR::caught($jxN75422);
            if (($jcN75422 instanceof \java\lang\Exception)) {
                $e = $jcN75422;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->VISIT, $e);
            } else {
                throw $jxN75422;
            }
        }
        return $this->TRUE;
    }
}

\org\allbinary\game\ag\ai\ThrustAIVisitor::jclinit();

