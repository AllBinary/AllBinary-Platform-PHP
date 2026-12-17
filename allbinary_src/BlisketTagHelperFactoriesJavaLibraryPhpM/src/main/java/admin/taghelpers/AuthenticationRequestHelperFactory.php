<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AuthenticationRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_AuthenticationRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_AuthenticationRequestHelperFactory) {
            return;
        }
        self::$jci_AuthenticationRequestHelperFactory = true;
    }

    public function initFields_AuthenticationRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AuthenticationRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_AuthenticationRequestHelperFactory();
        return $this;
    }
    public function getInstance_2_HashMap_PageContext($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\AuthenticationRequestHelper())->jinit_AuthenticationRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68900) {
            $jcN68900 = \JR::caught($jxN68900);
            if (($jcN68900 instanceof \java\lang\Exception)) {
                $e = $jcN68900;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68900;
            }
        }
    }
    public function getInstance_2_HashMap_HttpServletRequest($hashMap, $httpServletRequest) {
        try {
            return (new \admin\taghelpers\AuthenticationRequestHelper())->jinit_AuthenticationRequestHelper_2($hashMap, $httpServletRequest);
        } catch (\Throwable $jxN69200) {
            $jcN69200 = \JR::caught($jxN69200);
            if (($jcN69200 instanceof \java\lang\Exception)) {
                $e = $jcN69200;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69200;
            }
        }
    }
    public function getInstance_2($a1, $a2) {
        if (\JR::isA($a1, 'HashMap') && \JR::isA($a2, 'PageContext')) {
            return $this->getInstance_2_HashMap_PageContext($a1, $a2);
        }
        if (\JR::isA($a1, 'HashMap') && \JR::isA($a2, 'HttpServletRequest')) {
            return $this->getInstance_2_HashMap_HttpServletRequest($a1, $a2);
        }
        return $this->getInstance_2_HashMap_PageContext($a1, $a2);
    }
}

\admin\taghelpers\AuthenticationRequestHelperFactory::jclinit();

