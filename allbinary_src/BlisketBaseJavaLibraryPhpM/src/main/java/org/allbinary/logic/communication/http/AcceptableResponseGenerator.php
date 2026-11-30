<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http;

class AcceptableResponseGenerator extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_AcceptableResponseGenerator = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AcceptableResponseGenerator) {
            return;
        }
        self::$jci_AcceptableResponseGenerator = true;
        self::$instance = (new \org\allbinary\logic\communication\http\AcceptableResponseGenerator())->jinit_AcceptableResponseGenerator_0();
    }

    public function initFields_AcceptableResponseGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AcceptableResponseGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_AcceptableResponseGenerator();
        return $this;
    }
    public function get_1($httpServletRequest) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $acceptableResponseUtil = \org\allbinary\logic\communication\http\AcceptableResponseUtil::getInstance_0();
            $acceptable = $httpServletRequest->getHeader_1('accept');
            $result = $acceptableResponseUtil->getTagName_1(0);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTP)) {
                $this->logUtil->putF_3(('Request Type: ' . \JR::s($acceptable)), $this, $commonStrings->GET);
            }
            if (($acceptable !== null)) {
                $size = $acceptableResponseUtil->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    if ((\JS::compareTo_1($acceptable, $acceptableResponseUtil->get_1($index)) == 0)) {
                        $result = $acceptableResponseUtil->getTagName_1($index);
                    }
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTP)) {
                $this->logUtil->putF_3(('Response Type: ' . \JR::s($result)), $this, $commonStrings->GET);
            }
            return $result;
        } catch (\Throwable $jxN68407) {
            $jcN68407 = \JR::caught($jxN68407);
            if (($jcN68407 instanceof \java\lang\Exception)) {
                $e = $jcN68407;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN68407;
            }
        }
    }
}

\org\allbinary\logic\communication\http\AcceptableResponseGenerator::jclinit();

