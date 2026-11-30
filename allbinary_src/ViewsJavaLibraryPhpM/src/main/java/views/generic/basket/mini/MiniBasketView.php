<?php
// Generated Code Do Not Modify
namespace views\generic\basket\mini;

class MiniBasketView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public static $jci_MiniBasketView = false;

    public static function jclinit() {
        if (self::$jci_MiniBasketView) {
            return;
        }
        self::$jci_MiniBasketView = true;
    }

    public function initFields_MiniBasketView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_MiniBasketView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_MiniBasketView();
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $basketInterface = $this->getWeblisketSession_0()->getOrder_0()->getBasket_0();
            $basketNode = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\basket\BasketData::$BASKET);
            $totalNumberNode = $document->createElement_1(\org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_ITEMS);
            $totalNumberTextNode = $document->createTextNode_1(\JV::toString_0($basketInterface->getNumberOfItems_0()));
            $totalNumberNode->appendChild_1($totalNumberTextNode);
            $totalWeightNode = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\basket\BasketData::$TOTALWEIGHT);
            $totalWeightTextNode = $document->createTextNode_1(\JS::toString_0($basketInterface->getTotalWeight_0()));
            $totalWeightNode->appendChild_1($totalWeightTextNode);
            $subTotalNode = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\basket\BasketData::$SUBTOTAL);
            $subTotalTextNode = $document->createTextNode_1(\JV::toString_0($basketInterface->getSubTotal_0()));
            $subTotalNode->appendChild_1($subTotalTextNode);
            $basketNode->appendChild_1($totalNumberNode);
            $basketNode->appendChild_1($totalWeightNode);
            $basketNode->appendChild_1($subTotalNode);
            return $basketNode;
        } catch (\Throwable $jxN70603) {
            $jcN70603 = \JR::caught($jxN70603);
            if (($jcN70603 instanceof \java\lang\Exception)) {
                $e = $jcN70603;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70603;
            }
        }
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN71614) {
            $jcN71614 = \JR::caught($jxN71614);
            if (($jcN71614 instanceof \java\lang\Exception)) {
                $e = $jcN71614;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71614;
            }
        }
    }
}

\views\generic\basket\mini\MiniBasketView::jclinit();

