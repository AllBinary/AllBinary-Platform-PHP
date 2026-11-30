<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CustomLoaderHelper extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_CustomLoaderHelper = false;

    public static function jclinit() {
        if (self::$jci_CustomLoaderHelper) {
            return;
        }
        self::$jci_CustomLoaderHelper = true;
    }

    public function initFields_CustomLoaderHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_CustomLoaderHelper_2($hashMap, $pageContext) {
        $this->jinit_Object_0();
        $this->initFields_CustomLoaderHelper();
        return $this;
    }
    public function jinit_CustomLoaderHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomLoaderHelper();
        return $this;
    }
    public function getWebappPath_0() {
        try {
            return \org\allbinary\globals\URLGLOBALS::getWebappPath_0();
        } catch (\Throwable $jxN68492) {
            $jcN68492 = \JR::caught($jxN68492);
            if (($jcN68492 instanceof \java\lang\Exception)) {
                $e = $jcN68492;
            return null;
            } else {
                throw $jxN68492;
            }
        }
    }
    public function setWebappPath_1($path) {
        try {
            $urlGlobals = (new \org\allbinary\globals\AppUrlGlobals())->jinit_AppUrlGlobals_0();
            $urlGlobals->setWebappPath_1($path);
            \org\allbinary\globals\URLGLOBALS::init_1($urlGlobals);
        } catch (\Throwable $jxN68607) {
            $jcN68607 = \JR::caught($jxN68607);
            if (($jcN68607 instanceof \java\lang\Exception)) {
                $e = $jcN68607;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setWebappPath()', $e);
            }
            } else {
                throw $jxN68607;
            }
        }
    }
}

\admin\taghelpers\CustomLoaderHelper::jclinit();

