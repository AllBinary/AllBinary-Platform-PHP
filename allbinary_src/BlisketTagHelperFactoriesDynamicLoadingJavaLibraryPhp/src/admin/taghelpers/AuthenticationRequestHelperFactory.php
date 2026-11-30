<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AuthenticationRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_AuthenticationRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.AuthenticationRequestHelper';
    public static $FACTORYNAME = 'AuthenticationRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_AuthenticationRequestHelperFactory) {
            return;
        }
        self::$jci_AuthenticationRequestHelperFactory = true;
    }

    public function initFields_AuthenticationRequestHelperFactory() {
        return $this;
    }
    public function jinit_AuthenticationRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AuthenticationRequestHelperFactory();
        return $this;
    }
    public function getInstance_2_HashMap_PageContext($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
    public function getInstance_2_HashMap_HttpServletRequest($hashMap, $httpServletRequest) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $httpServletRequest);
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

