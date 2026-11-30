<?php
// Generated Code Do Not Modify
namespace admin\tags;

class CustomLoaderTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $webappPath = null;
    public static $jci_CustomLoaderTag = false;

    public static function jclinit() {
        if (self::$jci_CustomLoaderTag) {
            return;
        }
        self::$jci_CustomLoaderTag = true;
    }

    public function initFields_CustomLoaderTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CustomLoaderTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_CustomLoaderTag();
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setWebappPath_1($value) {
        $this->webappPath = $value;
    }
    public function setCustomLoaderWebappPath_0() {
        try {
            $urlGlobals = (new \org\allbinary\globals\AppUrlGlobals())->jinit_AppUrlGlobals_0();
            $urlGlobals->setWebappPath_1($this->webappPath);
            \org\allbinary\globals\URLGLOBALS::init_1($urlGlobals);
        } catch (\Throwable $jxN69125) {
            $jcN69125 = \JR::caught($jxN69125);
            if (($jcN69125 instanceof \java\lang\Exception)) {
                $e = $jcN69125;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setCustomLoaderWebappPath()', $e);
            }
            } else {
                throw $jxN69125;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->tagStrings->DO_START_TAG);
            }
            if (($this->command !== null)) {
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$SET) == 0)) {
                    $this->setCustomLoaderWebappPath_0();
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN69430) {
            $jcN69430 = \JR::caught($jxN69430);
            if (($jcN69430 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69430;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN69430 instanceof \java\lang\Exception)) {
                $e = $jcN69430;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN69430;
            }
        }
    }
}

\admin\tags\CustomLoaderTag::jclinit();

