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
        } catch (\Throwable $jxN69419) {
            $jcN69419 = \JR::caught($jxN69419);
            if (($jcN69419 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69419;
            $error = ((('Failed To Get Instance Args: HashMap=' . \JR::s($hashMap->toString_0())) . ' HttpServletRequest=') . \JR::str($httpServletRequest));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN69419 instanceof \java\lang\Exception)) {
                $e = $jcN69419;
            $error = 'Failed To Get Instance';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN69419;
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
        } catch (\Throwable $jxN70521) {
            $jcN70521 = \JR::caught($jxN70521);
            if (($jcN70521 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70521;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $error = ((('Failed To Get Instance Args: HashMap=' . \JR::s($hashMap->toString_0())) . ' PageContext=') . \JR::str($pageContext));
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN70521 instanceof \java\lang\Exception)) {
                $e = $jcN70521;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN70521;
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
        } catch (\Throwable $jxN71650) {
            $jcN71650 = \JR::caught($jxN71650);
            if (($jcN71650 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71650;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $error = ((('Failed To Get Instance Args: HashMap=' . \JR::s($hashMap->toString_0())) . ' PageContext=') . \JR::str($pageContext));
                $logUtil->put_4($error, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN71650 instanceof \java\lang\Exception)) {
                $e = $jcN71650;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN71650;
            }
        }
    }
    public static function getInstance_3($abeClientInformation, $factoryName, $className) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_2($abeClientInformation, $className);
            return $anyType;
        } catch (\Throwable $jxN72889) {
            $jcN72889 = \JR::caught($jxN72889);
            if (($jcN72889 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72889;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN72889 instanceof \java\lang\Exception)) {
                $e = $jcN72889;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, (\JR::s($factoryName) . '->HelperFactory'), 'getInstance(String, String, HashMap, PageContext)', $e);
            }
            return null;
            } else {
                throw $jxN72889;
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

