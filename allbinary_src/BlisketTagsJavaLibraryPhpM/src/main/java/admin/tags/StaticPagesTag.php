<?php
// Generated Code Do Not Modify
namespace admin\tags;

class StaticPagesTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $xslFile = null;
    public static $jci_StaticPagesTag = false;

    public static function jclinit() {
        if (self::$jci_StaticPagesTag) {
            return;
        }
        self::$jci_StaticPagesTag = true;
    }

    public function initFields_StaticPagesTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StaticPagesTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_StaticPagesTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\StaticPagesHelperFactory())->jinit_StaticPagesHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\StaticPagesRequestHelperFactory())->jinit_StaticPagesRequestHelperFactory_0());
        return $this;
    }
    public function setXsl_1($value) {
        $this->xslFile = $value;
    }
    public function generateStaticPages_0() {
        try {
            $anyType = (new \admin\taghelpers\StaticPagesRequestHelperFactory())->jinit_StaticPagesRequestHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('generateStaticPages', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70313) {
            $jcN70313 = \JR::caught($jxN70313);
            if (($jcN70313 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70313;
            throw \JR::t($e);
            } else if (($jcN70313 instanceof \java\lang\Exception)) {
                $e = $jcN70313;
            $error = 'Failed to generate staticpages table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'generateStaticPages()', $e);
            }
            return $error;
            } else {
                throw $jxN70313;
            }
        }
    }
    public function makePublic_0() {
        try {
            $anyType = (new \admin\taghelpers\StaticPagesRequestHelperFactory())->jinit_StaticPagesRequestHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('makePublic', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70855) {
            $jcN70855 = \JR::caught($jxN70855);
            if (($jcN70855 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70855;
            throw \JR::t($e);
            } else if (($jcN70855 instanceof \java\lang\Exception)) {
                $e = $jcN70855;
            $error = 'Failed to makePublic';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'makePublic()', $e);
            }
            return $error;
            } else {
                throw $jxN70855;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\logic\control\search\SearchData::$GENERATESTATICPAGES) == 0)) {
                        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->TEMPLATEFILENAME, $this->xslFile);
                        $output = $this->generateStaticPages_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1($output);
                        }
                    } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\logic\control\search\SearchData::$MAKEPUBLIC) == 0)) {
                        $output = $this->makePublic_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1($output);
                        }
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71393) {
            $jcN71393 = \JR::caught($jxN71393);
            if (($jcN71393 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71393;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71393 instanceof \java\lang\Exception)) {
                $e = $jcN71393;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71393;
            }
        }
    }
}

\admin\tags\StaticPagesTag::jclinit();

