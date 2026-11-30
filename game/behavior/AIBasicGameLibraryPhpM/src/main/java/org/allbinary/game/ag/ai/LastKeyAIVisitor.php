<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class LastKeyAIVisitor extends \org\allbinary\logic\util\visitor\Visitor {
    public $logUtil = null;
    public $TRUE = null;
    public static $jci_LastKeyAIVisitor = false;

    public static function jclinit() {
        if (self::$jci_LastKeyAIVisitor) {
            return;
        }
        self::$jci_LastKeyAIVisitor = true;
    }

    public function initFields_LastKeyAIVisitor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->TRUE = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE;
        return $this;
    }
    public function jinit_LastKeyAIVisitor_0() {
        $this->jinit_Visitor_0();
        $this->initFields_LastKeyAIVisitor();
        return $this;
    }
    public function visit_1($anyType) {
        try {
            $basicAI = $anyType;
            $key = $basicAI->getLastKey_0();
            if (($key != -1)) {
                $basicAI->processKeyAI_1($key);
            }
        } catch (\Throwable $jxN68926) {
            $jcN68926 = \JR::caught($jxN68926);
            if (($jcN68926 instanceof \java\lang\Exception)) {
                $e = $jcN68926;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->VISIT, $e);
            } else {
                throw $jxN68926;
            }
        }
        return $this->TRUE;
    }
}

\org\allbinary\game\ag\ai\LastKeyAIVisitor::jclinit();

