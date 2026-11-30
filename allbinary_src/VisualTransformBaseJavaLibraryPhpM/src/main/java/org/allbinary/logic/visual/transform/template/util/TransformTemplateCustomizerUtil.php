<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\util;

class TransformTemplateCustomizerUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $CUSTOMIZER_NAME = null;
    public $BODY_VIEWNAMEKEY = null;
    public $TITLE_VIEWNAMEKEY = null;
    public $GLOBALS_NEW = null;
    public $GLOBALS_INSERT = null;
    public $GLOBALS_DELETE = null;
    public $GLOBALS_EDIT = null;
    public $GLOBALS_UPDATE = null;
    public static $jci_TransformTemplateCustomizerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformTemplateCustomizerUtil) {
            return;
        }
        self::$jci_TransformTemplateCustomizerUtil = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\template\util\TransformTemplateCustomizerUtil())->jinit_TransformTemplateCustomizerUtil_0();
    }

    public function initFields_TransformTemplateCustomizerUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformTemplateCustomizerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformTemplateCustomizerUtil();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $SPACE = \org\allbinary\string\CommonSeps::getInstance_0()->SPACE;
        $this->CUSTOMIZER_NAME = (\JR::s($SPACE) . \JR::s(\org\allbinary\logic\visual\transform\info\CustomizerTransformInfoData::$NAME));
        $this->BODY_VIEWNAMEKEY = (\JR::s($SPACE) . \JR::s(\org\allbinary\logic\visual\transform\template\customizer\bodies\BodyData::getInstance_0()->VIEWNAMEKEY));
        $this->TITLE_VIEWNAMEKEY = (\JR::s($SPACE) . \JR::s(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->VIEWNAMEKEY));
        $this->GLOBALS_NEW = (\JR::s(\org\allbinary\globals\GLOBALS2::$NEW) . \JR::s($SPACE));
        $this->GLOBALS_INSERT = (\JR::s($commonStrings->INSERT) . \JR::s($SPACE));
        $this->GLOBALS_DELETE = (\JR::s($commonStrings->DELETE) . \JR::s($SPACE));
        $this->GLOBALS_EDIT = (\JR::s(\org\allbinary\globals\GLOBALS2::$EDIT) . \JR::s($SPACE));
        $this->GLOBALS_UPDATE = (\JR::s($commonStrings->UPDATE) . \JR::s($SPACE));
        return $this;
    }
    public function getPageNameHack_2($viewName, $storeName) {
        $SPACE = \org\allbinary\string\CommonSeps::getInstance_0()->SPACE;
        $ONE_EMPTY_STRING_ARRAY = \org\allbinary\logic\string\StringUtil::getInstance_0()->ONE_EMPTY_STRING_ARRAY;
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\JR::arr([(\JR::s($viewName) . \JR::s($SPACE))]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([(\JR::s($storeName) . \JR::s($SPACE))]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->CUSTOMIZER_NAME]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->BODY_VIEWNAMEKEY]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->TITLE_VIEWNAMEKEY]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->GLOBALS_NEW]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->GLOBALS_INSERT]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->GLOBALS_DELETE]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->GLOBALS_EDIT]), $ONE_EMPTY_STRING_ARRAY);
        $hashMap->put_2(\JR::arr([$this->GLOBALS_UPDATE]), $ONE_EMPTY_STRING_ARRAY);
        $replace = null;
        $rootViewName = $replace->all_1($viewName);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('RootViewName for ObjectConfig: ' . \JR::s($rootViewName)), $this, 'getPageNameHack');
        }
        return $rootViewName;
    }
}

\org\allbinary\logic\visual\transform\template\util\TransformTemplateCustomizerUtil::jclinit();

