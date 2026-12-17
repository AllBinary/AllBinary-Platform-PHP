<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class HelperFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_HelperFactory = false;

    public static function jclinit() {
        if (self::$jci_HelperFactory) {
            return;
        }
        self::$jci_HelperFactory = true;
    }

    public function initFields_HelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_HelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HelperFactory();
        return $this;
    }
    public static function getInstance_5_AbeClientInformationInterface_String_String_HashMap_HttpServletRequest($abeClientInformation, $factoryName, $className, $hashMap, $httpServletRequest) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $params = \JR::newArray(2, null);
            $classes = \JR::newArray(2, null);
            $abeFactory = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0();
            $classes[0] = \JR::getClass($hashMap);
            $classes[1] = $abeFactory->getClass_2($abeClientInformation, 'javax.servlet.http.HttpServletRequest');
            $params[0] = $hashMap;
            $params[1] = $httpServletRequest;
            $anyType = $abeFactory->getInstance_4($abeClientInformation, $className, $classes, $params);
            return $anyType;
        } catch (\Throwable $jxN69450) {
            $jcN69450 = \JR::caught($jxN69450);
            if (($jcN69450 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69450;
            $error = ((('Failed To Get Instance Args: HashMap=' . \JR::s($hashMap->toString_0())) . ' HttpServletRequest=') . \JR::str($httpServletRequest));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN69450 instanceof \java\lang\Exception)) {
                $e = $jcN69450;
            $error = 'Failed To Get Instance';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN69450;
            }
        }
    }
    public static function getInstance_5_AbeClientInformationInterface_String_String_HashMap_PageContext($abeClientInformation, $factoryName, $className, $hashMap, $pageContext) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $params = \JR::newArray(2, null);
            $classes = \JR::newArray(2, null);
            $abeFactory = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0();
            $classes[0] = \JR::getClass($hashMap);
            $classes[1] = $abeFactory->getClass_2($abeClientInformation, 'javax.servlet.jsp.PageContext');
            $params[0] = $hashMap;
            $params[1] = $pageContext;
            $anyType = $abeFactory->getInstance_4($abeClientInformation, $className, $classes, $params);
            return $anyType;
        } catch (\Throwable $jxN70552) {
            $jcN70552 = \JR::caught($jxN70552);
            if (($jcN70552 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70552;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $error = ((('Failed To Get Instance Args: HashMap=' . \JR::s($hashMap->toString_0())) . ' PageContext=') . \JR::str($pageContext));
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN70552 instanceof \java\lang\Exception)) {
                $e = $jcN70552;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN70552;
            }
        }
    }
    public static function getInstance_6($abeClientInformation, $factoryName, $className, $hashMap, $specialhashMap, $pageContext) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $params = \JR::newArray(3, null);
            $classes = \JR::newArray(3, null);
            $abeFactory = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0();
            $classes[0] = \JR::getClass($hashMap);
            $classes[1] = \JR::getClass($specialhashMap);
            $classes[2] = $abeFactory->getClass_2($abeClientInformation, 'javax.servlet.jsp.PageContext');
            $params[0] = $hashMap;
            $params[1] = $specialhashMap;
            $params[2] = $pageContext;
            $anyType = $abeFactory->getInstance_4($abeClientInformation, $className, $classes, $params);
            return $anyType;
        } catch (\Throwable $jxN71681) {
            $jcN71681 = \JR::caught($jxN71681);
            if (($jcN71681 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71681;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $error = ((('Failed To Get Instance Args: HashMap=' . \JR::s($hashMap->toString_0())) . ' PageContext=') . \JR::str($pageContext));
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN71681 instanceof \java\lang\Exception)) {
                $e = $jcN71681;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN71681;
            }
        }
    }
    public static function getInstance_3($abeClientInformation, $factoryName, $className) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_2($abeClientInformation, $className);
            return $anyType;
        } catch (\Throwable $jxN72920) {
            $jcN72920 = \JR::caught($jxN72920);
            if (($jcN72920 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72920;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN72920 instanceof \java\lang\Exception)) {
                $e = $jcN72920;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN72920;
            }
        }
    }
    public static function getInstance_5($a1, $a2, $a3, $a4, $a5) {
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isA($a4, 'HashMap') && \JR::isA($a5, 'HttpServletRequest')) {
            return self::getInstance_5_AbeClientInformationInterface_String_String_HashMap_HttpServletRequest($a1, $a2, $a3, $a4, $a5);
        }
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isA($a4, 'HashMap') && \JR::isA($a5, 'PageContext')) {
            return self::getInstance_5_AbeClientInformationInterface_String_String_HashMap_PageContext($a1, $a2, $a3, $a4, $a5);
        }
        return self::getInstance_5_AbeClientInformationInterface_String_String_HashMap_HttpServletRequest($a1, $a2, $a3, $a4, $a5);
    }
}

\admin\taghelpers\HelperFactory::jclinit();

