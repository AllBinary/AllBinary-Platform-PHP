<?php
// Generated Code Do Not Modify
namespace admin\tags;

class CategoryTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $xsl = null;
    public static $jci_CategoryTag = false;

    public static function jclinit() {
        if (self::$jci_CategoryTag) {
            return;
        }
        self::$jci_CategoryTag = true;
    }

    public function initFields_CategoryTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_CategoryTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\CategoryHelperFactory())->jinit_CategoryHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\CategoryRequestHelperFactory())->jinit_CategoryRequestHelperFactory_0());
        return $this;
    }
    public function setXsl_1($value) {
        $this->xsl = $value;
    }
    public function viewCategory_0() {
        try {
            $anyType = (new \admin\taghelpers\CategoryRequestHelperFactory())->jinit_CategoryRequestHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('viewCategory', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70197) {
            $jcN70197 = \JR::caught($jxN70197);
            if (($jcN70197 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70197;
            throw \JR::t($e);
            } else if (($jcN70197 instanceof \java\lang\Exception)) {
                $e = $jcN70197;
            $error = 'Failed to view a Category';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'viewCategory()', $e);
            }
            return $error;
            } else {
                throw $jxN70197;
            }
        }
    }
    public function viewCategories_0() {
        try {
            $anyType = (new \admin\taghelpers\CategoryRequestHelperFactory())->jinit_CategoryRequestHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('viewCategories', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70735) {
            $jcN70735 = \JR::caught($jxN70735);
            if (($jcN70735 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70735;
            throw \JR::t($e);
            } else if (($jcN70735 instanceof \java\lang\Exception)) {
                $e = $jcN70735;
            $error = 'Failed to view a Categories';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'viewCategories()', $e);
            }
            return $error;
            } else {
                throw $jxN70735;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->TEMPLATEFILENAME, $this->xsl);
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\category\CategoryData::getInstance_0()->VIEW) == 0)) {
                        $output = $this->viewCategory_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1($output);
                        }
                    } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\category\CategoryData::getInstance_0()->VIEW) == 0)) {
                        $output = $this->viewCategories_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1($output);
                        }
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71273) {
            $jcN71273 = \JR::caught($jxN71273);
            if (($jcN71273 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71273;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71273 instanceof \java\lang\Exception)) {
                $e = $jcN71273;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71273;
            }
        }
    }
}

\admin\tags\CategoryTag::jclinit();

