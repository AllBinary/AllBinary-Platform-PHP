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
        } catch (\Throwable $jxN70256) {
            $jcN70256 = \JR::caught($jxN70256);
            if (($jcN70256 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70256;
            throw \JR::t($e);
            } else if (($jcN70256 instanceof \java\lang\Exception)) {
                $e = $jcN70256;
            $error = 'Failed to generate staticpages table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'generateStaticPages()', $e);
            }
            return $error;
            } else {
                throw $jxN70256;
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
        } catch (\Throwable $jxN70798) {
            $jcN70798 = \JR::caught($jxN70798);
            if (($jcN70798 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70798;
            throw \JR::t($e);
            } else if (($jcN70798 instanceof \java\lang\Exception)) {
                $e = $jcN70798;
            $error = 'Failed to makePublic';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'makePublic()', $e);
            }
            return $error;
            } else {
                throw $jxN70798;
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
        } catch (\Throwable $jxN71336) {
            $jcN71336 = \JR::caught($jxN71336);
            if (($jcN71336 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71336;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71336 instanceof \java\lang\Exception)) {
                $e = $jcN71336;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71336;
            }
        }
    }
}

\admin\tags\StaticPagesTag::jclinit();

