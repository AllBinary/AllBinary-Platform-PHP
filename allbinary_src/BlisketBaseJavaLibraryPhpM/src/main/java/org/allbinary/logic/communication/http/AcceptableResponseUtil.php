<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http;

class AcceptableResponseUtil extends \java\lang\Object_ {
    public $candidateVector = null;
    public $tagNameVector = null;
    public static $jci_AcceptableResponseUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AcceptableResponseUtil) {
            return;
        }
        self::$jci_AcceptableResponseUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\http\AcceptableResponseUtil())->jinit_AcceptableResponseUtil_0();
        \org\allbinary\TsUtil::getInstance_0()->hashCode_1(\org\allbinary\logic\communication\http\AcceptableResponseFactory::getInstance_0()->HTML);
    }

    public function initFields_AcceptableResponseUtil() {
        $this->candidateVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->tagNameVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_AcceptableResponseUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AcceptableResponseUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    
    public function get_1($index) {
        return $this->candidateVector->get_1($index);
    }
    public function getTagName_1($index) {
        return $this->tagNameVector->get_1($index);
    }
    public function size_0() {
        return $this->candidateVector->size_0();
    }
}

\org\allbinary\logic\communication\http\AcceptableResponseUtil::jclinit();

