<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http;

class AcceptableResponse extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_AcceptableResponse = false;

    public static function jclinit() {
        if (self::$jci_AcceptableResponse) {
            return;
        }
        self::$jci_AcceptableResponse = true;
    }

    public function initFields_AcceptableResponse() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AcceptableResponse_3($candidate, $tagName, $index) {
        $this->jinit_Object_0();
        $this->initFields_AcceptableResponse();
        $this->logUtil->putF_3($tagName, $this, $this->commonStrings->CONSTRUCTOR);
        $acceptableResponseUtil = \org\allbinary\logic\communication\http\AcceptableResponseUtil::getInstance_0();
        $acceptableResponseUtil->candidateVector->addAt_2($index, $candidate);
        $acceptableResponseUtil->tagNameVector->addAt_2($index, $tagName);
        return $this;
    }
}

\org\allbinary\logic\communication\http\AcceptableResponse::jclinit();

