<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasketRequestHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $basicItemData = null;
    public $weblisketSession = null;
    public $storeFrontInterface = null;
    public $propertiesHashMap = null;
    public $pageContext = null;
    public $request = null;
    public $id = null;
    public $num = null;
    public $MAX = 0;
    public static $jci_BasketRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_BasketRequestHelper) {
            return;
        }
        self::$jci_BasketRequestHelper = true;
    }

    public function initFields_BasketRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        $this->MAX = 200;
        return $this;
    }
    public function jinit_BasketRequestHelper_2($propertiesHashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_BasketRequestHelper();
        $this->propertiesHashMap = $propertiesHashMap;
        $this->pageContext = $pageContext;
        $this->request = $pageContext->getRequest_0();
        $storeName = $propertiesHashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        if (($storeName !== null)) {
            $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        } else {
            $this->storeFrontInterface = (new \org\allbinary\business\context\modules\storefront\StoreFront())->jinit_StoreFront_0();
        }
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($propertiesHashMap, $pageContext);
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->id = $this->request->getParameter_1($this->basicItemData->ID);
        $this->num = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\basket\BasketData::$ITEMTOTALINBASKET);
    }
    public function addItemToBasket_0() {
        try {
            if ((($this->id !== null) && ($this->num !== null))) {
                $basket = $this->weblisketSession->getOrder_0()->getBasket_0();
                if ((\org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->getItem_1($this->id) === null)) {
                    return false;
                }
                $basket->addItem_2($this->id, $this->num);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Successfully added item to Basket', $this, 'addItemToBasket()');
            }
            return true;
        } catch (\Throwable $jxN73011) {
            $jcN73011 = \JR::caught($jxN73011);
            if (($jcN73011 instanceof \java\lang\Exception)) {
                $e = $jcN73011;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'addItemToBasket()', $e);
            }
            return false;
            } else {
                throw $jxN73011;
            }
        }
    }
    public function removeItemFromBasket_0() {
        try {
            if (($this->id !== null)) {
                $basket = $this->weblisketSession->getOrder_0()->getBasket_0();
                $basket->removeItem_1($this->id);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Successfully removed item from Basket', $this, 'removeItemFromBasket()');
            }
            return true;
        } catch (\Throwable $jxN73580) {
            $jcN73580 = \JR::caught($jxN73580);
            if (($jcN73580 instanceof \java\lang\Exception)) {
                $e = $jcN73580;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removeItemFromBasket()', $e);
            }
            return false;
            } else {
                throw $jxN73580;
            }
        }
    }
    public function adjustBasket_0() {
        try {
            $basket = $this->weblisketSession->getOrder_0()->getBasket_0();
            if ((($this->id !== null) && ($this->num !== null))) {
                $basket->adjustItem_2($this->id, $this->num);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Successfull Adjusted Basket', $this, 'adjustBasket()');
            }
            return true;
        } catch (\Throwable $jxN74032) {
            $jcN74032 = \JR::caught($jxN74032);
            if (($jcN74032 instanceof \java\lang\Exception)) {
                $e = $jcN74032;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'adjustBasket()', $e);
            }
            return false;
            } else {
                throw $jxN74032;
            }
        }
    }
}

\admin\taghelpers\BasketRequestHelper::jclinit();

