<?php
// Generated Code Do Not Modify
namespace admin\tags;

class CustomLoaderTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $webappPath = null;
    public $propertiesHashMap = null;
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
            $anyType = (new \admin\taghelpers\CustomLoaderHelperFactory())->jinit_CustomLoaderHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $methodParams = \JR::arr([\JR::getClass($this->webappPath)]);
            $methodArgs = \JR::arr([$this->webappPath]);
            $setMethod = $helperClass->getMethod_2('setWebappPath', $methodParams);
            $setMethod->invoke_2($anyType, $methodArgs);
        } catch (\Throwable $jxN70961) {
            $jcN70961 = \JR::caught($jxN70961);
            if (($jcN70961 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70961;
            throw \JR::t($e);
            } else if (($jcN70961 instanceof \java\lang\Exception)) {
                $e = $jcN70961;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setCustomLoaderWebappPath()', $e);
            }
            } else {
                throw $jxN70961;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->tagStrings->DO_START_TAG);
            }
            if (($this->command !== null)) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$SET) == 0)) {
                    $this->setCustomLoaderWebappPath_0();
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71519) {
            $jcN71519 = \JR::caught($jxN71519);
            if (($jcN71519 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71519;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71519 instanceof \java\lang\Exception)) {
                $e = $jcN71519;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71519;
            }
        }
    }
}

\admin\tags\CustomLoaderTag::jclinit();

