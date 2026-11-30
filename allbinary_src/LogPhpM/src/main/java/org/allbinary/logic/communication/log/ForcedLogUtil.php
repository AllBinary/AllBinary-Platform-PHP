<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class ForcedLogUtil extends \java\lang\Object_ {
    public static $jci_ForcedLogUtil = false;

    public static function jclinit() {
        if (self::$jci_ForcedLogUtil) {
            return;
        }
        self::$jci_ForcedLogUtil = true;
    }

    public function initFields_ForcedLogUtil() {
        return $this;
    }

    public function jinit_ForcedLogUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ForcedLogUtil();
        return $this;
    }
    public static function log_2($message, $anyType) {
        try {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($message));
        } catch (\Throwable $jxN66468) {
            $jcN66468 = \JR::caught($jxN66468);
            if (($jcN66468 instanceof \java\lang\Exception)) {
                $e = $jcN66468;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4(\org\allbinary\string\CommonStrings::getInstance_0()->EXCEPTION, $anyType, 'log', $e);
            } else {
                throw $jxN66468;
            }
        }
    }
}

\org\allbinary\logic\communication\log\ForcedLogUtil::jclinit();

