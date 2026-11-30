<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class UrlGlobalsViewFactory extends \java\lang\Object_ {
    public static $jci_UrlGlobalsViewFactory = false;

    public static function jclinit() {
        if (self::$jci_UrlGlobalsViewFactory) {
            return;
        }
        self::$jci_UrlGlobalsViewFactory = true;
    }

    public function initFields_UrlGlobalsViewFactory() {
        return $this;
    }
    public function jinit_UrlGlobalsViewFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UrlGlobalsViewFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\globals\UrlGlobalsView())->jinit_UrlGlobalsView_0();
        } catch (\Throwable $jxN68382) {
            $jcN68382 = \JR::caught($jxN68382);
            if (($jcN68382 instanceof \java\lang\Exception)) {
                $e = $jcN68382;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'GlobalsViewFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68382;
            }
        }
    }
}

\org\allbinary\globals\UrlGlobalsViewFactory::jclinit();

