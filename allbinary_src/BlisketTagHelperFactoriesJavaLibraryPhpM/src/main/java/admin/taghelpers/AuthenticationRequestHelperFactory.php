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
        } catch (\Throwable $jxN68872) {
            $jcN68872 = \JR::caught($jxN68872);
            if (($jcN68872 instanceof \java\lang\Exception)) {
                $e = $jcN68872;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68872;
            }
        }
    }
    public function getInstance_2_HashMap_HttpServletRequest($hashMap, $httpServletRequest) {
        try {
            return (new \admin\taghelpers\AuthenticationRequestHelper())->jinit_AuthenticationRequestHelper_2($hashMap, $httpServletRequest);
        } catch (\Throwable $jxN69172) {
            $jcN69172 = \JR::caught($jxN69172);
            if (($jcN69172 instanceof \java\lang\Exception)) {
                $e = $jcN69172;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69172;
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

