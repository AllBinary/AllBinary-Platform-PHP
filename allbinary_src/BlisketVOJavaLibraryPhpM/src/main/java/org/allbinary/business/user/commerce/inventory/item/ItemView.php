<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item;

class ItemView extends \java\lang\Object_ {
    public $itemInterface = null;
    public $vector = null;
    public static $jci_ItemView = false;

    public static function jclinit() {
        if (self::$jci_ItemView) {
            return;
        }
        self::$jci_ItemView = true;
    }

    public function initFields_ItemView() {
        return $this;
    }
    public function jinit_ItemView_2($itemInterface, $vector) {
        $this->jinit_Object_0();
        $this->initFields_ItemView();
        $this->itemInterface = $itemInterface;
        $this->vector = $vector;
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->itemInterface->toHashMap_0();
        $keySet = $hashMap->keySet_0();
        $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\item\ItemData::$ITEM);
        $basicItemView = (new \org\allbinary\business\user\commerce\inventory\item\BasicItemView())->jinit_BasicItemView_2($this->itemInterface, $this->vector);
        $node->appendChild_1($basicItemView->toXmlNode_1($document));
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $nameArray = $keySet->toArray_0();
        $size = \count($nameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $name = $nameArray[$index];
            $value = $hashMap->get_1($name);
            $value = $stringUtil->getNonNull_1($value);
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $value));
        }
        $shippingAddressNode = $document->createElement_1(\org\allbinary\business\user\address\StreetAddressData::$NAME);
        $shippingAddressNode->appendChild_1($this->itemInterface->getShippingAddress_0()->toXmlNode_1($document));
        return $node;
    }
}

\org\allbinary\business\user\commerce\inventory\item\ItemView::jclinit();

