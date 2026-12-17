<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AuthenticationHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_AuthenticationHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_AuthenticationHelperFactory) {
            return;
        }
        self::$jci_AuthenticationHelperFactory = true;
    }

    public function initFields_AuthenticationHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AuthenticationHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_AuthenticationHelperFactory();
        return $this;
    }
    public function getInstance_2_HashMap_PageContext($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\AuthenticationHelper())->jinit_AuthenticationHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69160) {
            $jcN69160 = \JR::caught($jxN69160);
            if (($jcN69160 instanceof \java\lang\Exception)) {
                $e = $jcN69160;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69160;
            }
        }
    }
    public function getInstance_2_HashMap_HttpServletRequest($hashMap, $httpServletRequest) {
        try {
            return (new \admin\taghelpers\AuthenticationHelper())->jinit_AuthenticationHelper_2($hashMap, $httpServletRequest);
        } catch (\Throwable $jxN69460) {
            $jcN69460 = \JR::caught($jxN69460);
            if (($jcN69460 instanceof \java\lang\Exception)) {
                $e = $jcN69460;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69460;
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

\admin\taghelpers\AuthenticationHelperFactory::jclinit();

