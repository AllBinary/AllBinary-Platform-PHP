<?php
// Generated Code Do Not Modify
namespace tags\generic\inventory;

class InventoryTag extends \tags\StoreValidationTransformTag {
    public $logUtil = null;
    public static $jci_InventoryTag = false;

    public static function jclinit() {
        if (self::$jci_InventoryTag) {
            return;
        }
        self::$jci_InventoryTag = true;
    }

    public function initFields_InventoryTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InventoryTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_InventoryTag();
        return $this;
    }
    public function search_0() {
        try {
            $anyType = (new \taghelpers\InventoryHelperFactory())->jinit_InventoryHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('search', null);
            $result = $method->invoke_2($anyType, null);
            $this->pageContext->getOut_0()->print_1($result);
        } catch (\Throwable $jxN70536) {
            $jcN70536 = \JR::caught($jxN70536);
            if (($jcN70536 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70536;
            throw \JR::t($e);
            } else if (($jcN70536 instanceof \java\lang\Exception)) {
                $e = $jcN70536;
            $error = 'Failed to search Inventory by keyword';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'search()', $e);
            }
            try {
                $this->pageContext->getOut_0()->print_1((\JR::s($error) . '<br>'));
                $this->pageContext->getOut_0()->print_1((('Exception: ' . \JR::str($e)) . '<br>'));
            } catch (\Throwable $jxN71025) {
                $jcN71025 = \JR::caught($jxN71025);
                if (($jcN71025 instanceof \java\lang\Exception)) {
                    $e2 = $jcN71025;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                    $this->logUtil->put_4('Exception in Exception Handling', $this, 'search()', $e);
                }
                } else {
                    throw $jxN71025;
                }
            }
            } else {
                throw $jxN70536;
            }
        }
    }
    public function viewSummary_0() {
        try {
            $anyType = (new \taghelpers\InventoryHelperFactory())->jinit_InventoryHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('viewSummary', null);
            $result = $method->invoke_2($anyType, null);
            $this->pageContext->getOut_0()->print_1($result);
        } catch (\Throwable $jxN71338) {
            $jcN71338 = \JR::caught($jxN71338);
            if (($jcN71338 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71338;
            throw \JR::t($e);
            } else if (($jcN71338 instanceof \java\lang\Exception)) {
                $e = $jcN71338;
            $error = 'Failed to View Summary';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'viewSummary()', $e);
            }
            try {
                $this->pageContext->getOut_0()->print_1((\JR::s($error) . '<br>'));
                $this->pageContext->getOut_0()->print_1((('Exception: ' . \JR::str($e)) . '<br>'));
            } catch (\Throwable $jxN71827) {
                $jcN71827 = \JR::caught($jxN71827);
                if (($jcN71827 instanceof \java\lang\Exception)) {
                    $e2 = $jcN71827;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                    $this->logUtil->put_4('Exception in Exception Handling', $this, 'viewSummary())', $e);
                }
                } else {
                    throw $jxN71827;
                }
            }
            } else {
                throw $jxN71338;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$SEARCH) == 0)) {
                    $this->setName_1('Basic Search Inventory View');
                    $this->setObjectFile_1('views.generic.inventory.AutoSearchValidationInventoryView');
                    $this->search_0();
                    return static::$EVAL_BODY_INCLUDE;
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEWSUMMARY) == 0)) {
                    $this->setName_1('Basic Inventory View');
                    $this->setObjectFile_1('views.generic.inventory.AutoValidationInventoryView');
                    $this->viewSummary_0();
                    return static::$EVAL_BODY_INCLUDE;
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    $this->setName_1('Basic Inventory View');
                    $this->setObjectFile_1('views.generic.inventory.AutoValidationInventoryView');
                    return parent::doStartTag_0();
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN72140) {
            $jcN72140 = \JR::caught($jxN72140);
            if (($jcN72140 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72140;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN72140 instanceof \java\lang\Exception)) {
                $e = $jcN72140;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN72140;
            }
        }
    }
}

\tags\generic\inventory\InventoryTag::jclinit();

