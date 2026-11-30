<?php
// Generated Code Do Not Modify
namespace views\generic\inventory;

class InventoryView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public static $jci_InventoryView = false;

    public static function jclinit() {
        if (self::$jci_InventoryView) {
            return;
        }
        self::$jci_InventoryView = true;
    }

    public function initFields_InventoryView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InventoryView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_InventoryView();
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Starting', $this, 'toXmlNode');
            }
            $inventoryEntityInterface = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
            $inventoryNode = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\InventoryData::$INVENTORY);
            $itemVector = $inventoryEntityInterface->getItems_1(\org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getTransformInfoInterface_0()->getStoreName_0()));
            $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_ITEMS_ON_THIS_PAGE, \JN::toString_0(\JR::box('Integer', $itemVector->size_0()))));
            $size = $itemVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $itemInterface = $itemVector->get_1($index);
                if (($itemInterface !== null)) {
                    $node = (new \org\allbinary\business\user\commerce\inventory\item\BasicItemView())->jinit_BasicItemView_2($itemInterface, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0())->toXmlNode_1($document);
                    $inventoryNode->appendChild_1($node);
                } else {
                    $this->logUtil->putF_3('Inventory', $this, 'toXmlNode');
                }
            }
            return $inventoryNode;
        } catch (\Throwable $jxN75541) {
            $jcN75541 = \JR::caught($jxN75541);
            if (($jcN75541 instanceof \java\lang\Exception)) {
                $e = $jcN75541;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN75541;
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
        } catch (\Throwable $jxN76624) {
            $jcN76624 = \JR::caught($jxN76624);
            if (($jcN76624 instanceof \java\lang\Exception)) {
                $e = $jcN76624;
            $error = 'Failed to view Inventory';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            return $error;
            } else {
                throw $jxN76624;
            }
        }
    }
}

\views\generic\inventory\InventoryView::jclinit();

