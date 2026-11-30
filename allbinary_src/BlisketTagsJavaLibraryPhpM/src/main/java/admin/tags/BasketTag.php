<?php
// Generated Code Do Not Modify
namespace admin\tags;

class BasketTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $storeName = null;
    public $propertiesHashMap = null;
    public static $jci_BasketTag = false;

    public static function jclinit() {
        if (self::$jci_BasketTag) {
            return;
        }
        self::$jci_BasketTag = true;
    }

    public function initFields_BasketTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasketTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_BasketTag();
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function isBasketEmpty_0() {
        try {
            $anyType = (new \admin\taghelpers\BasketHelperFactory())->jinit_BasketHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('isBasketEmpty', null);
            $emptyBoolean = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($emptyBoolean);
        } catch (\Throwable $jxN70778) {
            $jcN70778 = \JR::caught($jxN70778);
            if (($jcN70778 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70778;
            throw \JR::t($e);
            } else if (($jcN70778 instanceof \java\lang\Exception)) {
                $e = $jcN70778;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isBasketEmpty()', $e);
            }
            return true;
            } else {
                throw $jxN70778;
            }
        }
    }
    public function addItemToBasket_0() {
        try {
            $anyType = (new \admin\taghelpers\BasketRequestHelperFactory())->jinit_BasketRequestHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('addItemToBasket', null);
            $emptyBoolean = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($emptyBoolean);
        } catch (\Throwable $jxN71250) {
            $jcN71250 = \JR::caught($jxN71250);
            if (($jcN71250 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71250;
            throw \JR::t($e);
            } else if (($jcN71250 instanceof \java\lang\Exception)) {
                $e = $jcN71250;
            $error = 'Failed to add item from Basket';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'addItemToBasket()', $e);
            }
            return false;
            } else {
                throw $jxN71250;
            }
        }
    }
    public function removeItemFromBasket_0() {
        try {
            $anyType = (new \admin\taghelpers\BasketRequestHelperFactory())->jinit_BasketRequestHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('removeItemFromBasket', null);
            $emptyBoolean = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($emptyBoolean);
        } catch (\Throwable $jxN71753) {
            $jcN71753 = \JR::caught($jxN71753);
            if (($jcN71753 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71753;
            throw \JR::t($e);
            } else if (($jcN71753 instanceof \java\lang\Exception)) {
                $e = $jcN71753;
            $error = 'Failed to remove item from Basket';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removeItemFromBasket()', $e);
            }
            return false;
            } else {
                throw $jxN71753;
            }
        }
    }
    public function adjustBasket_0() {
        try {
            $anyType = (new \admin\taghelpers\BasketRequestHelperFactory())->jinit_BasketRequestHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('adjustBasket', null);
            $emptyBoolean = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($emptyBoolean);
        } catch (\Throwable $jxN72256) {
            $jcN72256 = \JR::caught($jxN72256);
            if (($jcN72256 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72256;
            throw \JR::t($e);
            } else if (($jcN72256 instanceof \java\lang\Exception)) {
                $e = $jcN72256;
            $error = 'Failed to Adjust Basket';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'adjustBasket()', $e);
            }
            return false;
            } else {
                throw $jxN72256;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (($this->command !== null)) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $this->propertiesHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                if ((\JS::compareTo_1($this->command, \org\allbinary\business\user\commerce\inventory\basket\BasketData::$INSERT) == 0)) {
                    if ((!$this->addItemToBasket_0())) {
                        $this->pageContext->getOut_0()->println_1('Item is not currently being sold.<p/>');
                    }
                } else if ((\JS::compareTo_1($this->command, \org\allbinary\business\user\commerce\inventory\basket\BasketData::$DELETE) == 0)) {
                    $this->removeItemFromBasket_0();
                } else if ((\JS::compareTo_1($this->command, \org\allbinary\business\user\commerce\inventory\basket\BasketData::$ADJUST) == 0)) {
                    $this->adjustBasket_0();
                } else if ((\JS::compareTo_1($this->command, \org\allbinary\business\user\commerce\inventory\basket\BasketData::$ISEMPTY) == 0)) {
                    if ($this->isBasketEmpty_0()) {
                        return $this->EVAL_BODY_INCLUDE;
                    } else {
                        return static::$SKIP_BODY;
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN72759) {
            $jcN72759 = \JR::caught($jxN72759);
            if (($jcN72759 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72759;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN72759 instanceof \java\lang\Exception)) {
                $e = $jcN72759;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN72759;
            }
        }
    }
}

\admin\tags\BasketTag::jclinit();

